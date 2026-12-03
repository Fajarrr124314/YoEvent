<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Event;
use App\Models\Participant;
use App\Models\Registration;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AdminCertificateTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_cannot_access_certificate_print_hub(): void
    {
        $response = $this->get(route('admin.certificates.print_hub'));
        $response->assertRedirect(route('user.google.redirect'));
    }

    public function test_admin_can_access_certificate_print_hub(): void
    {
        $response = $this->withSession($this->adminSession())
            ->get(route('admin.certificates.print_hub'));

        $response->assertStatus(200);
        $response->assertSee('Cetak Sertifikat Peserta', false);
        $response->assertSee('A4 Landscape', false);
        $response->assertSee('Montserrat', false);
        // Ensure no rule forces both canvas and img visible (which caused double QR error)
        $response->assertDontSee('.qr-box-inner img,' . "\n" . '    .qr-box-inner canvas {' . "\n" . '        display: block !important;', false);
        $response->assertSee('.qr-box-inner:has(img[src]:not([src=""]):not([style*="display: none"])) canvas', false);
    }

    public function test_event_selection_loads_uppercase_participant_names(): void
    {
        $event = Event::create([
            'title' => 'Lomba Mewarnai Ceria',
            'slug' => 'lomba-mewarnai-ceria',
            'category' => 'LOMBA',
            'description' => 'Lomba mewarnai anak',
            'event_date' => Carbon::now()->addDays(5),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'location' => 'Lantai 1',
            'quota' => 50,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
        ]);

        $p1 = Participant::create([
            'name' => 'haviza almahyra hanifa',
            'email' => 'haviza@example.com',
            'phone' => '081234567890',
        ]);

        $p2 = Participant::create([
            'name' => 'Ranudira Rakabhumi T',
            'email' => 'ranudira@example.com',
            'phone' => '081234567891',
        ]);

        Registration::create([
            'reg_code' => 'YKR-TEST-001',
            'event_id' => $event->id,
            'participant_id' => $p1->id,
            'status' => 'REGISTERED',
            'is_checked_in' => true,
        ]);

        Registration::create([
            'reg_code' => 'YKR-TEST-002',
            'event_id' => $event->id,
            'participant_id' => $p2->id,
            'status' => 'REGISTERED',
            'is_checked_in' => false,
        ]);

        // Access with event_id
        $response = $this->withSession($this->adminSession())
            ->get(route('admin.certificates.print_hub', ['event_id' => $event->id]));

        $response->assertStatus(200);
        // Participant names must be strictly uppercase
        $response->assertSee('HAVIZA ALMAHYRA HANIFA');
        $response->assertSee('RANUDIRA RAKABHUMI T');

        // Test filter checked_in only
        $checkedInResponse = $this->withSession($this->adminSession())
            ->get(route('admin.certificates.print_hub', ['event_id' => $event->id, 'filter' => 'checked_in']));

        $checkedInResponse->assertStatus(200);
        $checkedInResponse->assertSee('HAVIZA ALMAHYRA HANIFA');
        $checkedInResponse->assertDontSee('RANUDIRA RAKABHUMI T');
    }

    public function test_admin_can_upload_and_save_certificate_template_to_database(): void
    {
        Storage::fake('public');

        $event = Event::create([
            'title' => 'Event Template Test',
            'slug' => 'event-template-test',
            'category' => 'WORKSHOP',
            'description' => 'Test upload template',
            'event_date' => Carbon::now()->addDays(5),
            'start_time' => '10:00',
            'end_time' => '13:00',
            'location' => 'Lantai 2',
            'quota' => 30,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
        ]);

        $file = UploadedFile::fake()->image('cert_design.png', 1920, 1080);

        $response = $this->withSession($this->adminSession())
            ->post(route('admin.certificates.upload_template', $event->id), [
                'template_image' => $file,
            ]);

        $response->assertSessionHas('success');
        $event->refresh();

        $this->assertNotNull($event->certificate_template_path);
        $this->assertTrue($event->certificate_ready);
        Storage::disk('public')->assertExists($event->certificate_template_path);
    }

    public function test_admin_can_save_tuning_settings_to_database(): void
    {
        $event = Event::create([
            'title' => 'Event Tuning Test',
            'slug' => 'event-tuning-test',
            'category' => 'KULINER',
            'description' => 'Test tuning settings',
            'event_date' => Carbon::now()->addDays(5),
            'start_time' => '10:00',
            'end_time' => '13:00',
            'location' => 'Lantai 2',
            'quota' => 30,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
        ]);

        $response = $this->withSession($this->adminSession())
            ->post(route('admin.certificates.save_settings', $event->id), [
                'top_pos' => 55.4,
                'font_size' => 36,
                'show_qr' => 1,
                'qr_position' => 'bottom_center',
                'qr_size' => 85,
                'qr_top_pos' => 82.5,
            ]);

        $response->assertSessionHas('success');
        $event->refresh();

        $this->assertEquals(55.4, (float)$event->certificate_top_pos);
        $this->assertEquals(36, (int)$event->certificate_font_size);
        $this->assertTrue($event->certificate_show_qr);
        $this->assertEquals('bottom_center', $event->certificate_qr_position);
        $this->assertEquals(85, $event->certificate_qr_size);
        $this->assertEquals(82.5, (float)$event->certificate_qr_top_pos);
        $this->assertTrue($event->certificate_ready);
    }

    public function test_admin_can_save_custom_free_drag_qr_position_to_database(): void
    {
        $event = Event::create([
            'title' => 'Event Drag QR Test',
            'slug' => 'event-drag-qr-test',
            'category' => 'KULINER',
            'description' => 'Test free drag QR position',
            'event_date' => Carbon::now()->addDays(5),
            'start_time' => '10:00',
            'end_time' => '13:00',
            'location' => 'Lantai 2',
            'quota' => 30,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
        ]);

        $response = $this->withSession($this->adminSession())
            ->post(route('admin.certificates.save_settings', $event->id), [
                'top_pos' => 50.0,
                'font_size' => 32,
                'show_qr' => 1,
                'qr_position' => 'custom',
                'qr_size' => 90,
                'qr_top_pos' => 78.5,
                'qr_left_pos' => 42.3,
            ]);

        $response->assertSessionHas('success');
        $event->refresh();

        $this->assertEquals('custom', $event->certificate_qr_position);
        $this->assertEquals(78.5, (float)$event->certificate_qr_top_pos);
        $this->assertEquals(42.3, (float)$event->certificate_qr_left_pos);
        $this->assertEquals(90, $event->certificate_qr_size);
    }

    public function test_certificate_qr_verification_token_works_publicly(): void
    {
        $event = Event::create([
            'title' => 'Event Validasi QR Test',
            'slug' => 'event-validasi-qr-test',
            'category' => 'KOMUNITAS',
            'description' => 'Test verifikasi keaslian',
            'event_date' => Carbon::now()->addDays(5),
            'start_time' => '10:00',
            'end_time' => '13:00',
            'location' => 'Lantai 2',
            'quota' => 30,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
        ]);

        $participant = Participant::create([
            'name' => 'Budi Verifikasi',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
        ]);

        $reg = Registration::create([
            'reg_code' => 'YKR-VERIFY-001',
            'event_id' => $event->id,
            'participant_id' => $participant->id,
            'status' => 'REGISTERED',
            'is_checked_in' => true,
        ]);

        // Access Print Hub to trigger certificate generation with verify_token
        $response = $this->withSession($this->adminSession())
            ->get(route('admin.certificates.print_hub', ['event_id' => $event->id]));

        $response->assertStatus(200);

        // Check Certificate record was created in database
        $this->assertDatabaseHas('certificates', [
            'event_id' => $event->id,
            'participant_id' => $participant->id,
            'registration_id' => $reg->id,
        ]);

        $cert = \App\Models\Certificate::where('registration_id', $reg->id)->first();
        $this->assertNotNull($cert);
        $this->assertNotNull($cert->verify_token);
        $this->assertNotNull($cert->certificate_number);

        // Public test: Scan QR leads to /verify/{token}
        $verifyResponse = $this->get(route('certificates.verify', $cert->verify_token));
        $verifyResponse->assertStatus(200);
        $verifyResponse->assertSee('SERTIFIKAT RESMI TERVERIFIKASI', false);
        $verifyResponse->assertSee('Dokumen Asli & Sah', false);
        $verifyResponse->assertSee($cert->certificate_number);
        $verifyResponse->assertSee('Budi Verifikasi');
    }

    public function test_user_can_download_synchronized_certificate_pdf(): void
    {
        $event = Event::create([
            'title' => 'Lomba Mewarnai Anak Ceria',
            'slug' => 'lomba-mewarnai-anak-ceria-test',
            'category' => 'LOMBA',
            'description' => 'Test PDF Download',
            'event_date' => Carbon::now()->addDays(2),
            'start_time' => '08:00',
            'end_time' => '11:00',
            'location' => 'Atrium',
            'quota' => 20,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
            'certificate_top_pos' => 52.8,
            'certificate_font_size' => 32,
            'certificate_show_qr' => true,
            'certificate_qr_position' => 'bottom_center',
            'certificate_qr_size' => 75,
            'certificate_qr_top_pos' => 83.5,
        ]);

        $participant = Participant::create([
            'name' => 'fajar nur farrijal',
            'email' => 'fajar@example.com',
            'phone' => '081299998888',
        ]);

        $reg = Registration::create([
            'reg_code' => 'YKR-PDF-001',
            'event_id' => $event->id,
            'participant_id' => $participant->id,
            'status' => 'REGISTERED',
            'is_checked_in' => true,
        ]);

        $cert = \App\Models\Certificate::create([
            'certificate_number' => 'YKR-CERT-2026-87803',
            'verify_token' => 'TEST_TOKEN_PDF_87803',
            'event_id' => $event->id,
            'participant_id' => $participant->id,
            'registration_id' => $reg->id,
            'role' => 'Peserta',
            'issued_at' => Carbon::now(),
        ]);

        $downloadResponse = $this->get(route('certificates.download', $cert->id));
        $downloadResponse->assertStatus(200);
        $downloadResponse->assertHeader('Content-Type', 'application/pdf');
        $this->assertTrue(strlen($downloadResponse->getContent()) > 1000);
    }
}

