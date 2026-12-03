<?php

namespace Tests\Feature;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEventShareQrTest extends TestCase
{
    use RefreshDatabase;

    private function createEvent(): Event
    {
        return Event::create([
            'title' => 'Lomba Mewarnai Anak Yogya',
            'slug' => 'lomba-mewarnai-anak-yogya',
            'category' => 'Anak & Keluarga',
            'description' => 'Deskripsi event mewarnai',
            'event_date' => Carbon::now()->addDays(5),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'location' => 'Atrium Utama Yogya Grand Karawang',
            'quota' => 50,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
        ]);
    }

    public function test_admin_can_access_event_qr_svg(): void
    {
        $event = $this->createEvent();

        $response = $this->withSession($this->adminSession())
            ->get(route('admin.events.qr_svg', $event->id));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/svg+xml');
        $this->assertStringContainsString('<svg', $response->getContent());
    }

    public function test_admin_can_download_event_qr_svg(): void
    {
        $event = $this->createEvent();

        $response = $this->withSession($this->adminSession())
            ->get(route('admin.events.qr_svg', ['id' => $event->id, 'download' => 1]));

        $response->assertOk();
        $response->assertHeader('Content-Disposition', 'attachment; filename="QR-' . $event->slug . '.svg"');
    }

    public function test_creating_event_flashes_newly_created_event_id(): void
    {
        $response = $this->withSession($this->adminSession())
            ->post(route('admin.events.store'), [
                'title' => 'Cooking Class Spesial Chef Yogya',
                'category' => 'Kuliner & Lifestyle',
                'event_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
                'start_time' => '10:00',
                'end_time' => '13:00',
                'location' => 'FoodLife Lt. 3 Yogya Grand Karawang',
                'quota' => 30,
                'price' => 25000,
                'is_paid' => '1',
                'description' => 'Event cooking class seru',
                'status' => 'UPCOMING',
            ]);

        $event = Event::where('slug', 'cooking-class-spesial-chef-yogya')->first();
        $this->assertNotNull($event);

        $response->assertRedirect(route('admin.events.index'));
        $response->assertSessionHas('newly_created_event_id', $event->id);
    }

    public function test_events_index_displays_qr_and_link_button(): void
    {
        $event = $this->createEvent();

        $response = $this->withSession($this->adminSession())
            ->get(route('admin.events.index'));

        $response->assertOk();
        $response->assertSee('QR & Link', false);
        $response->assertSee('share_event_modal', false);
        $response->assertSee('Unduh Flyer Promosi (PNG)');
    }
}
