<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Event;
use App\Models\Participant;
use App\Models\Registration;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CertificateZipTest extends TestCase
{
    use RefreshDatabase;

    private const ADMIN = 'admin-test@example.com';

    protected function setUp(): void
    {
        // Pengaman: test ini hanya boleh jalan di database SQLite memori (phpunit.xml), jangan pernah MySQL asli.
        if (getenv('DB_CONNECTION') !== 'sqlite' || getenv('DB_DATABASE') !== ':memory:') {
            $this->markTestSkipped('Bukan database test SQLite memori.');
        }

        parent::setUp();
        config(['services.google.admin_emails' => [self::ADMIN]]);
    }

    private function admin(): self
    {
        return $this->withSession(['admin_authenticated' => true, 'admin_email' => self::ADMIN]);
    }

    private function makeEvent(bool $ready): Event
    {
        return Event::create([
            'title' => 'Lomba Mewarnai ZIP',
            'slug' => 'lomba-mewarnai-zip-' . ($ready ? 'ready' : 'draft'),
            'category' => 'LOMBA',
            'description' => 'Test ZIP',
            'event_date' => Carbon::now()->addDays(3),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'location' => 'Atrium',
            'quota' => 50,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
            'certificate_ready' => $ready,
        ]);
    }

    private function register(Event $event, string $name, string $email, bool $checkedIn, string $code): Registration
    {
        $p = Participant::create(['name' => $name, 'email' => $email, 'phone' => '81234567890']);

        return Registration::create([
            'reg_code' => $code,
            'event_id' => $event->id,
            'participant_id' => $p->id,
            'status' => 'REGISTERED',
            'is_checked_in' => $checkedIn,
        ]);
    }

    private function zipEntries($response): array
    {
        $path = $response->baseResponse->getFile()->getPathname();
        $zip = new \ZipArchive();
        $this->assertTrue($zip->open($path) === true, 'ZIP tidak bisa dibuka');

        $entries = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            $entries[$name] = substr((string) $zip->getFromIndex($i), 0, 5);
        }
        $zip->close();
        @unlink($path);

        return $entries;
    }

    public function test_guest_cannot_download_zip(): void
    {
        $event = $this->makeEvent(true);
        $this->get(route('admin.certificates.zip', $event->id))
            ->assertRedirect(route('user.google.redirect'));
    }

    public function test_zip_contains_one_pdf_per_participant_named_by_name(): void
    {
        $event = $this->makeEvent(true);
        $this->register($event, 'budi santoso', 'budi@example.com', true, 'YKR-ZIP-001');
        $this->register($event, 'Budi Santoso', 'budi2@example.com', false, 'YKR-ZIP-002');
        $this->register($event, 'Ani / Putri: "Kecil"', 'ani@example.com', true, 'YKR-ZIP-003');

        $response = $this->admin()->get(route('admin.certificates.zip', $event->id));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/zip');
        $this->assertStringContainsString('Sertifikat-lomba-mewarnai-zip.zip', (string) $response->headers->get('Content-Disposition'));

        $entries = $this->zipEntries($response);
        ksort($entries);
        $this->assertSame(['Ani Putri Kecil.pdf', 'Budi Santoso (2).pdf', 'Budi Santoso.pdf'], array_keys($entries));
        foreach ($entries as $head) {
            $this->assertSame('%PDF-', $head);
        }

        // Kode sertifikat & token baru memakai awalan YKR
        $this->assertSame(3, Certificate::where('event_id', $event->id)->count());
        foreach (Certificate::all() as $cert) {
            $this->assertStringStartsWith('YKR-CERT-', $cert->certificate_number);
            $this->assertStringStartsWith('ykr-', $cert->verify_token);
        }
    }

    public function test_zip_follows_checked_in_filter(): void
    {
        $event = $this->makeEvent(true);
        $this->register($event, 'Hadir Satu', 'h1@example.com', true, 'YKR-ZIP-101');
        $this->register($event, 'Tidak Hadir', 'th@example.com', false, 'YKR-ZIP-102');

        $response = $this->admin()->get(route('admin.certificates.zip', ['id' => $event->id, 'filter' => 'checked_in']));

        $response->assertOk();
        $this->assertSame(['Hadir Satu.pdf'], array_keys($this->zipEntries($response)));
    }

    public function test_zip_refused_when_certificate_not_ready(): void
    {
        $event = $this->makeEvent(false);
        $this->register($event, 'Belum Siap', 'bs@example.com', true, 'YKR-ZIP-201');

        $this->admin()->from(route('admin.certificates.print_hub', ['event_id' => $event->id]))
            ->get(route('admin.certificates.zip', $event->id))
            ->assertRedirect(route('admin.certificates.print_hub', ['event_id' => $event->id]))
            ->assertSessionHas('error');

        $this->assertSame(0, Certificate::count());
    }

    public function test_print_hub_shows_zip_button_when_ready(): void
    {
        $event = $this->makeEvent(true);
        $this->register($event, 'Tombol Zip', 'tz@example.com', true, 'YKR-ZIP-301');

        $this->admin()->get(route('admin.certificates.print_hub', ['event_id' => $event->id]))
            ->assertOk()
            ->assertSee('Unduh semua sertifikat (ZIP, 1 PDF)', false)
            ->assertSee(route('admin.certificates.zip', ['id' => $event->id, 'filter' => 'all']), false);
    }
}
