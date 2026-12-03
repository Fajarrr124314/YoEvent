<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Event;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventArchiveTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        // Pengaman: hanya di database test SQLite memori (phpunit.xml), tidak pernah MySQL asli.
        if (getenv('DB_CONNECTION') !== 'sqlite' || getenv('DB_DATABASE') !== ':memory:') {
            $this->markTestSkipped('Bukan database test SQLite memori.');
        }

        parent::setUp();
    }

    private function makeEvent(string $slug, bool $archived = false): Event
    {
        $event = Event::create([
            'title' => 'Acara ' . $slug,
            'slug' => $slug,
            'category' => 'LOMBA',
            'description' => 'Test arsip',
            'event_date' => Carbon::now()->subDays(3),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'location' => 'Atrium',
            'quota' => 50,
            'price' => 0,
            'is_paid' => false,
            'status' => 'COMPLETED',
            'certificate_ready' => true,
        ]);

        if ($archived) {
            $event->archived_at = now();
            $event->save();
        }

        return $event;
    }

    /** @return array{0: Registration, 1: Certificate} */
    private function participantWithCertificate(Event $event, string $email = 'budi@example.com', string $code = 'YKR-ARS-001'): array
    {
        $participant = Participant::create(['name' => 'Budi Arsip', 'email' => $email, 'phone' => '81234567890']);
        $reg = Registration::create([
            'reg_code' => $code,
            'event_id' => $event->id,
            'participant_id' => $participant->id,
            'status' => 'CHECKED_IN',
            'is_checked_in' => true,
        ]);
        $cert = Certificate::create([
            'certificate_number' => 'YKR-CERT-2026-' . substr($code, -3),
            'verify_token' => 'ykr-token-' . strtolower(substr($code, -3)),
            'event_id' => $event->id,
            'participant_id' => $participant->id,
            'registration_id' => $reg->id,
            'role' => 'Peserta',
            'issued_at' => now(),
        ]);

        return [$reg, $cert];
    }

    public function test_admin_can_archive_and_restore_event(): void
    {
        $event = $this->makeEvent('acara-a');

        $this->withSession($this->adminSession())
            ->post(route('admin.events.archive', $event->id))
            ->assertRedirect(route('admin.events.index'))
            ->assertSessionHas('success');
        $this->assertNotNull($event->fresh()->archived_at);

        // Hilang dari daftar event aktif, muncul di Arsip Acara
        $this->withSession($this->adminSession())->get(route('admin.events.index'))
            ->assertOk()->assertDontSee('Acara acara-a')->assertSee('Arsip Acara (1)');
        $this->withSession($this->adminSession())->get(route('admin.events.archived'))
            ->assertOk()->assertSee('Acara acara-a');

        $this->withSession($this->adminSession())
            ->post(route('admin.events.restore', $event->id))
            ->assertRedirect(route('admin.events.archived'));
        $this->assertNull($event->fresh()->archived_at);
    }

    public function test_guest_cannot_archive(): void
    {
        $event = $this->makeEvent('acara-b');

        $this->post(route('admin.events.archive', $event->id))->assertRedirect(route('user.google.redirect'));
        $this->assertNull($event->fresh()->archived_at);
    }

    public function test_archived_event_hidden_from_public_and_registration_closed(): void
    {
        $this->makeEvent('acara-aktif');
        $archived = $this->makeEvent('acara-lama', true);

        $user = \App\Models\User::firstOrCreate(
            ['email' => 'x@example.com'],
            ['name' => 'X', 'password' => bcrypt('password')]
        );

        $this->get(route('home'))->assertOk()->assertSee('Acara acara-aktif')->assertDontSee('Acara acara-lama');
        $this->get(route('events.show', $archived->slug))->assertNotFound();
        $this->actingAs($user)->post(route('events.register', $archived->slug), ['name' => 'X', 'email' => 'x@example.com', 'phone' => '81234567890'])
            ->assertNotFound();
    }

    public function test_certificate_of_archived_event_still_valid_and_downloadable(): void
    {
        $event = $this->makeEvent('acara-sertifikat', true);
        [, $cert] = $this->participantWithCertificate($event);

        $this->get(route('certificates.verify', $cert->verify_token))
            ->assertOk()->assertSee($cert->certificate_number)->assertSee('Budi Arsip');

        $this->get(route('certificates.search', ['q' => $cert->certificate_number]))
            ->assertOk()->assertSee($cert->certificate_number);

        $download = $this->get(route('certificates.download_token', $cert->verify_token));
        $download->assertOk();
        $download->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_user_account_still_shows_certificate_of_archived_event(): void
    {
        $event = $this->makeEvent('acara-akun', true);
        [, $cert] = $this->participantWithCertificate($event, 'budi@example.com');
        $user = User::create(['name' => 'Budi', 'email' => 'budi@example.com', 'password' => 'x']);

        $this->actingAs($user)->get(route('user.account'))
            ->assertOk()
            ->assertSee('Acara selesai')
            ->assertSee($cert->certificate_number)
            ->assertSee(route('certificates.download_token', $cert->verify_token), false)
            ->assertDontSee('Tampilkan QR');
    }

    public function test_certificate_survives_registration_delete_and_stays_in_account(): void
    {
        $event = $this->makeEvent('acara-hapus-peserta');
        [$reg, $cert] = $this->participantWithCertificate($event, 'sari@example.com', 'YKR-ARS-002');
        $user = User::create(['name' => 'Sari', 'email' => 'sari@example.com', 'password' => 'x']);

        $this->withSession($this->adminSession())
            ->delete(route('admin.registrations.destroy', $reg->id))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('registrations', ['id' => $reg->id]);
        $this->assertDatabaseHas('certificates', ['id' => $cert->id, 'registration_id' => null]);

        $this->get(route('certificates.verify', $cert->verify_token))->assertOk();
        $this->actingAs($user)->get(route('user.account'))
            ->assertOk()->assertSee('Sertifikat lainnya')->assertSee($cert->certificate_number);
    }

    public function test_event_with_certificates_cannot_be_hard_deleted(): void
    {
        $event = $this->makeEvent('acara-terlindungi', true);
        [, $cert] = $this->participantWithCertificate($event, 'ani@example.com', 'YKR-ARS-003');

        $this->withSession($this->adminSession())
            ->delete(route('admin.events.destroy', $event->id))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('events', ['id' => $event->id]);
        $this->assertDatabaseHas('certificates', ['id' => $cert->id]);

        // Pengaman di level database juga menolak.
        $this->expectException(QueryException::class);
        $event->delete();
    }

    public function test_active_event_must_be_archived_before_delete(): void
    {
        $event = $this->makeEvent('acara-aktif-hapus');

        $this->withSession($this->adminSession())
            ->delete(route('admin.events.destroy', $event->id))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('events', ['id' => $event->id]);
    }

    public function test_archived_event_without_certificates_can_be_deleted(): void
    {
        $event = $this->makeEvent('acara-salah-input', true);

        $this->withSession($this->adminSession())
            ->delete(route('admin.events.destroy', $event->id))
            ->assertRedirect(route('admin.events.archived'));
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_scanner_rejects_check_in_for_archived_event(): void
    {
        $event = $this->makeEvent('acara-scan', true);
        $participant = Participant::create(['name' => 'Scan', 'email' => 'scan@example.com', 'phone' => '81234567890']);
        $reg = Registration::create([
            'reg_code' => 'YKR-SCAN-001', 'event_id' => $event->id, 'participant_id' => $participant->id,
            'status' => 'REGISTERED', 'is_checked_in' => false,
        ]);

        $this->postJson(route('api.checkin'), ['reg_code' => $reg->reg_code])
            ->assertOk()->assertJson(['success' => false, 'status' => 'ARCHIVED']);
        $this->assertFalse($reg->fresh()->is_checked_in);
    }

    public function test_admin_can_still_open_archived_event_participants_and_certificates(): void
    {
        $event = $this->makeEvent('acara-admin-buka', true);
        $this->participantWithCertificate($event, 'dewi@example.com', 'YKR-ARS-004');

        $this->withSession($this->adminSession())
            ->get(route('admin.registrations.index', ['event_id' => $event->id]))
            ->assertOk()->assertSee('Acara diarsipkan');

        $this->withSession($this->adminSession())
            ->get(route('admin.certificates.print_hub', ['event_id' => $event->id]))
            ->assertOk()->assertSee('[Arsip] Acara acara-admin-buka', false)->assertSee('Unduh semua sertifikat', false);
    }
}
