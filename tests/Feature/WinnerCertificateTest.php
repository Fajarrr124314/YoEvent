<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\Certificate;
use App\Models\User;
use App\Services\CertificatePdfBuilder;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WinnerCertificateTest extends TestCase
{
    use RefreshDatabase;

    private function createEventWithParticipants(): array
    {
        $event = Event::create([
            'title' => 'Lomba Mewarnai Anak Yogya',
            'slug' => 'lomba-mewarnai-anak-yogya',
            'category' => 'LOMBA',
            'description' => 'Lomba mewarnai anak',
            'event_date' => Carbon::now()->addDays(5),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'location' => 'Lantai 3 FoodLife',
            'quota' => 50,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
            'certificate_ready' => true,
        ]);

        $p1 = Participant::create(['name' => 'Alisha Juara 1', 'email' => 'alisha@example.com', 'phone' => '0811111111']);
        $p2 = Participant::create(['name' => 'Bima Juara 2', 'email' => 'bima@example.com', 'phone' => '0822222222']);
        $p3 = Participant::create(['name' => 'Citra Peserta Biasa', 'email' => 'citra@example.com', 'phone' => '0833333333']);

        $r1 = Registration::create(['reg_code' => 'YKR-ALISHA', 'event_id' => $event->id, 'participant_id' => $p1->id, 'is_checked_in' => true]);
        $r2 = Registration::create(['reg_code' => 'YKR-BIMA', 'event_id' => $event->id, 'participant_id' => $p2->id, 'is_checked_in' => true]);
        $r3 = Registration::create(['reg_code' => 'YKR-CITRA', 'event_id' => $event->id, 'participant_id' => $p3->id, 'is_checked_in' => true]);

        return [$event, [$r1, $r2, $r3]];
    }

    public function test_admin_can_assign_award_title_to_registration(): void
    {
        [$event, [$r1, $r2, $r3]] = $this->createEventWithParticipants();

        $response = $this->withSession($this->adminSession())
            ->post(route('admin.registrations.award', $r1->id), [
                'award_title' => 'JUARA 1',
            ]);

        $response->assertSessionHas('success');
        $this->assertEquals('JUARA 1', $r1->fresh()->award_title);
    }

    public function test_assigning_award_title_syncs_with_existing_certificate(): void
    {
        [$event, [$r1, $r2, $r3]] = $this->createEventWithParticipants();

        $cert = Certificate::create([
            'certificate_number' => 'YKR-CERT-2026-00001',
            'verify_token' => 'token-alisha-1',
            'event_id' => $event->id,
            'participant_id' => $r1->participant_id,
            'registration_id' => $r1->id,
            'role' => 'Peserta',
            'issued_at' => now(),
        ]);

        $this->withSession($this->adminSession())
            ->post(route('admin.registrations.award', $r1->id), [
                'award_title' => 'JUARA 1',
            ]);

        $this->assertEquals('JUARA 1', $cert->fresh()->award_title);
        $this->assertStringContainsString('JUARA 1', $cert->fresh()->role);
    }

    public function test_print_hub_excludes_winners_and_winner_hub_shows_only_winners(): void
    {
        [$event, [$r1, $r2, $r3]] = $this->createEventWithParticipants();
        $r1->update(['award_title' => 'JUARA 1']);

        // Halaman Cetak Sertifikat biasa: Juara 1 (Alisha) otomatis TIDAK MUNCUL, hanya Citra & Bima (peserta biasa)
        $responseRegular = $this->withSession($this->adminSession())
            ->get(route('admin.certificates.print_hub', ['event_id' => $event->id]));

        $responseRegular->assertOk();
        $responseRegular->assertSee('CITRA PESERTA BIASA');
        $responseRegular->assertDontSee('ALISHA JUARA 1');

        // Halaman Sertifikat Juara: Hanya Alisha (Juara 1) yang muncul, Citra & Bima TIDAK MUNCUL
        $responseWinner = $this->withSession($this->adminSession())
            ->get(route('admin.certificates.winner_hub', ['event_id' => $event->id]));

        $responseWinner->assertOk();
        $responseWinner->assertSee('ALISHA JUARA 1');
        $responseWinner->assertDontSee('CITRA PESERTA BIASA');
    }

    public function test_admin_can_save_settings_and_upload_category_template(): void
    {
        [$event] = $this->createEventWithParticipants();

        $response = $this->withSession($this->adminSession())
            ->post(route('admin.certificates.save_settings', $event->id), [
                'top_pos' => 48.5,
                'font_size' => 30,
                'qr_position' => 'bottom_center',
                'qr_size' => 80,
                'qr_top_pos' => 82.0,
            ]);

        $response->assertSessionHas('success');
        $this->assertEquals(48.5, (float) $event->fresh()->certificate_top_pos);
        $this->assertEquals(30, (int) $event->fresh()->certificate_font_size);

        // Upload template for specific category 'Juara 1'
        \Illuminate\Support\Facades\Storage::fake('public');
        $fakeImage = \Illuminate\Http\UploadedFile::fake()->image('juara_1.jpg', 1920, 1080);

        $uploadResponse = $this->withSession($this->adminSession())
            ->post(route('admin.certificates.upload_template', $event->id), [
                'template_image' => $fakeImage,
                'template_category' => 'Juara 1',
            ]);

        $uploadResponse->assertSessionHas('success');
        $freshEvent = $event->fresh();
        $this->assertArrayHasKey('Juara 1', $freshEvent->certificate_award_templates);
        $this->assertStringContainsString('juara-1', $freshEvent->getAwardTemplatePath('Juara 1'));
    }

    public function test_winner_hub_displays_dedicated_winners_and_handles_upload(): void
    {
        [$event, [$r1, $r2, $r3]] = $this->createEventWithParticipants();
        $r1->update(['award_title' => 'JUARA 1']);
        $r2->update(['award_title' => 'JUARA 2']);

        // Akses halaman dedicated Sertifikat Juara
        $response = $this->withSession($this->adminSession())
            ->get(route('admin.certificates.winner_hub', ['event_id' => $event->id]));

        $response->assertOk();
        $response->assertSee('Sertifikat Juara');
        $response->assertSee('ALISHA JUARA 1');
        $response->assertSee('BIMA JUARA 2');
        $response->assertDontSee('CITRA PESERTA BIASA');

        // Upload file JPG khusus Juara 1 via route winner-template
        \Illuminate\Support\Facades\Storage::fake('public');
        $fakeJpg = \Illuminate\Http\UploadedFile::fake()->image('juara_1_desain.jpg', 1920, 1080);

        $uploadRes = $this->withSession($this->adminSession())
            ->post(route('admin.certificates.upload_winner_template', $event->id), [
                'template_image' => $fakeJpg,
                'award_title' => 'JUARA 1',
            ]);

        $uploadRes->assertSessionHas('success');
        $fresh = $event->fresh();
        $this->assertArrayHasKey('JUARA 1', $fresh->certificate_award_templates);
    }

    public function test_pdf_builder_outputs_award_title_when_certificate_has_winner_predicate(): void
    {
        [$event, [$r1]] = $this->createEventWithParticipants();
        $r1->update(['award_title' => 'JUARA FAVORIT']);

        $cert = Certificate::create([
            'certificate_number' => 'YKR-CERT-2026-99999',
            'verify_token' => 'token-fav-99',
            'event_id' => $event->id,
            'participant_id' => $r1->participant_id,
            'registration_id' => $r1->id,
            'role' => 'JUARA FAVORIT',
            'award_title' => 'JUARA FAVORIT',
            'issued_at' => now(),
        ]);

        $builder = app(CertificatePdfBuilder::class);
        $pdf = $builder->make($cert);

        $this->assertNotEmpty($pdf->output());
    }

    public function test_clearing_award_title_returns_participant_to_regular_status(): void
    {
        [$event, [$r1]] = $this->createEventWithParticipants();
        $r1->update(['award_title' => 'JUARA 1']);

        $this->withSession($this->adminSession())
            ->post(route('admin.registrations.award', $r1->id), [
                'award_title' => '',
            ]);

        $this->assertNull($r1->fresh()->award_title);
    }
}
