<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\EventPartnership;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PartnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_access_partnership_page_from_header(): void
    {
        $response = $this->get(route('partnerships.index'));

        $response->assertStatus(200);
        $response->assertSee('Wujudkan Event Sukses Anda di', false);
        $response->assertSee('Kerjasama Event', false);
        $response->assertSee('Formulir Rencana Kerjasama Event', false);
    }

    public function test_user_header_contains_kerjasama_event_link(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee(route('partnerships.index'));
        $response->assertSee('Kerjasama Event');
    }

    public function test_user_can_submit_partnership_proposal(): void
    {
        Storage::fake('public');

        $payload = [
            'institution_name' => 'Komunitas K-Pop Karawang Dance',
            'contact_person' => 'Rina Melati',
            'phone' => '081298761234',
            'email' => 'rina@kpopkarawang.com',
            'event_title' => 'Karawang Dance Cover Championship Vol. 2',
            'category' => 'MUSIK_DANCE',
            'estimated_date' => '2026-12-20',
            'estimated_time' => '10:00 - 18:00 WIB',
            'estimated_participants' => '150 - 300 Orang',
            'preferred_location' => 'Atrium Utama Lantai 1',
            'facility_needs' => ['Panggung Acara', 'Sound System & Mic', 'Kelistrikan Daya Tinggi'],
            'description' => 'Kami ingin mengadakan kompetisi cover dance dengan peserta se-Jabodetabek dan Karawang.',
            'proposal_file' => UploadedFile::fake()->create('proposal_kpop.pdf', 500, 'application/pdf'),
        ];

        $response = $this->post(route('partnerships.store'), $payload);

        $response->assertRedirect(route('partnerships.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('event_partnerships', [
            'institution_name' => 'Komunitas K-Pop Karawang Dance',
            'contact_person' => 'Rina Melati',
            'phone' => '081298761234',
            'event_title' => 'Karawang Dance Cover Championship Vol. 2',
            'status' => 'PENDING',
        ]);

        $partnership = EventPartnership::first();
        $this->assertNotNull($partnership);
        $this->assertNotNull($partnership->proposal_path);
        Storage::disk('public')->assertExists($partnership->proposal_path);
    }

    public function test_unauthenticated_cannot_access_admin_partnerships(): void
    {
        $response = $this->get(route('admin.partnerships.index'));
        $response->assertRedirect(route('user.google.redirect'));
    }

    public function test_admin_can_view_and_manage_partnerships(): void
    {
        $partnership = EventPartnership::create([
            'institution_name' => 'Sanggar Seni Karawang',
            'contact_person' => 'Pak Budi',
            'phone' => '081234567890',
            'event_title' => 'Pentas Seni Budaya Tradisional',
            'category' => 'KOMUNITAS',
            'preferred_location' => 'Atrium Utama Lantai 1',
            'description' => 'Pagelaran kesenian jaipong dan wayang golek modern.',
            'status' => 'PENDING',
        ]);

        // Access as Admin
        $response = $this->withSession($this->adminSession())
            ->get(route('admin.partnerships.index'));

        $response->assertStatus(200);
        $response->assertSee('Pengajuan Kerjasama Event');
        $response->assertSee('Sanggar Seni Karawang');
        $response->assertSee('Pak Budi');
        $response->assertSee('Pentas Seni Budaya Tradisional');

        // Admin updates status to CONTACTED
        $updateResponse = $this->withSession($this->adminSession())
            ->patch(route('admin.partnerships.update_status', $partnership->id), [
                'status' => 'CONTACTED',
                'admin_notes' => 'Sudah ditelepon via WA, jadwal disesuaikan minggu depan.',
            ]);

        $updateResponse->assertSessionHas('success');
        $partnership->refresh();
        $this->assertEquals('CONTACTED', $partnership->status);
        $this->assertEquals('Sudah ditelepon via WA, jadwal disesuaikan minggu depan.', $partnership->admin_notes);

        // Admin can delete partnership
        $deleteResponse = $this->withSession($this->adminSession())
            ->delete(route('admin.partnerships.destroy', $partnership->id));

        $deleteResponse->assertSessionHas('success');
        $this->assertDatabaseMissing('event_partnerships', ['id' => $partnership->id]);
    }
}
