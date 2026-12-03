<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Event;
use Carbon\Carbon;

class CountdownScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_state_and_countdown_attributes(): void
    {
        // 1. Upcoming registration event
        $upcomingEvent = Event::create([
            'title' => 'Upcoming Event Test',
            'slug' => 'upcoming-event-test',
            'category' => 'WORKSHOP',
            'description' => 'Deskripsi event test',
            'event_date' => Carbon::now()->addDays(10),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'location' => 'Lantai 1',
            'quota' => 50,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
            'registration_opens_at' => Carbon::now()->addDays(2),
            'registration_closes_at' => Carbon::now()->addDays(8),
        ]);

        $this->assertEquals('UPCOMING_OPEN', $upcomingEvent->registration_state);
        $this->assertFalse($upcomingEvent->is_registration_open);
        $this->assertNotNull($upcomingEvent->countdown_target);
        $this->assertEquals('opens', $upcomingEvent->countdown_target['type']);

        // 2. Open registration event with closing deadline
        $openEvent = Event::create([
            'title' => 'Open Event Test',
            'slug' => 'open-event-test',
            'category' => 'KULINER',
            'description' => 'Deskripsi event test',
            'event_date' => Carbon::now()->addDays(5),
            'start_time' => '10:00',
            'end_time' => '14:00',
            'location' => 'Lantai 2',
            'quota' => 30,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
            'registration_opens_at' => Carbon::now()->subDays(1),
            'registration_closes_at' => Carbon::now()->addDays(3),
        ]);

        $this->assertEquals('OPEN', $openEvent->registration_state);
        $this->assertTrue($openEvent->is_registration_open);
        $this->assertNotNull($openEvent->countdown_target);
        $this->assertEquals('closes', $openEvent->countdown_target['type']);

        // 3. Closed registration event
        $closedEvent = Event::create([
            'title' => 'Closed Event Test',
            'slug' => 'closed-event-test',
            'category' => 'KOMUNITAS',
            'description' => 'Deskripsi event test',
            'event_date' => Carbon::now()->addDays(1),
            'start_time' => '13:00',
            'end_time' => '16:00',
            'location' => 'Atrium',
            'quota' => 20,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
            'registration_opens_at' => Carbon::now()->subDays(5),
            'registration_closes_at' => Carbon::now()->subHour(),
        ]);

        $this->assertEquals('CLOSED', $closedEvent->registration_state);
        $this->assertFalse($closedEvent->is_registration_open);
        $this->assertNull($closedEvent->countdown_target);
    }

    public function test_cannot_register_if_registration_not_open_yet(): void
    {
        $upcomingEvent = Event::create([
            'title' => 'Upcoming Event Block Test',
            'slug' => 'upcoming-event-block-test',
            'category' => 'WORKSHOP',
            'description' => 'Deskripsi event test',
            'event_date' => Carbon::now()->addDays(10),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'location' => 'Lantai 1',
            'quota' => 50,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
            'registration_opens_at' => Carbon::now()->addDays(2),
            'registration_closes_at' => Carbon::now()->addDays(8),
        ]);

        $user = \App\Models\User::firstOrCreate(
            ['email' => 'john@example.com'],
            ['name' => 'John Doe', 'password' => bcrypt('password')]
        );

        $response = $this->actingAs($user)->post(route('events.register', $upcomingEvent->slug), [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '081234567890',
            'gender' => 'L',
            'address' => 'Karawang',
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('registrations', [
            'email' => 'john@example.com',
        ]);
    }

    public function test_cannot_register_if_registration_closed(): void
    {
        $closedEvent = Event::create([
            'title' => 'Closed Event Block Test',
            'slug' => 'closed-event-block-test',
            'category' => 'WORKSHOP',
            'description' => 'Deskripsi event test',
            'event_date' => Carbon::now()->addDays(2),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'location' => 'Lantai 1',
            'quota' => 50,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
            'registration_opens_at' => Carbon::now()->subDays(3),
            'registration_closes_at' => Carbon::now()->subMinutes(10),
        ]);

        $user = \App\Models\User::firstOrCreate(
            ['email' => 'jane@example.com'],
            ['name' => 'Jane Doe', 'password' => bcrypt('password')]
        );

        $response = $this->actingAs($user)->post(route('events.register', $closedEvent->slug), [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '081234567890',
            'gender' => 'P',
            'address' => 'Karawang',
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('registrations', [
            'email' => 'jane@example.com',
        ]);
    }

    public function test_can_register_when_open(): void
    {
        $openEvent = Event::create([
            'title' => 'Open Event Register Test',
            'slug' => 'open-event-register-test',
            'category' => 'LOMBA',
            'description' => 'Deskripsi event test',
            'event_date' => Carbon::now()->addDays(5),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'location' => 'Lantai 1',
            'quota' => 50,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
            'registration_opens_at' => Carbon::now()->subHour(),
            'registration_closes_at' => Carbon::now()->addDays(2),
        ]);

        $user = \App\Models\User::firstOrCreate(
            ['email' => 'sukses@example.com'],
            ['name' => 'Sukses Daftar', 'password' => bcrypt('password')]
        );

        $response = $this->actingAs($user)->post(route('events.register', $openEvent->slug), [
            'name' => 'Sukses Daftar',
            'email' => 'sukses@example.com',
            'phone' => '081234567890',
            'gender' => 'L',
            'address' => 'Karawang',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('participants', [
            'name' => 'Sukses Daftar',
            'email' => 'sukses@example.com',
        ]);
        $this->assertDatabaseHas('registrations', [
            'event_id' => $openEvent->id,
        ]);
    }

    public function test_admin_can_set_and_update_registration_schedules(): void
    {
        $opensAt = Carbon::now()->addDays(1)->format('Y-m-d\TH:i');
        $closesAt = Carbon::now()->addDays(5)->format('Y-m-d\TH:i');

        // Test create
        $response = $this->withSession($this->adminSession())
            ->post(route('admin.events.store'), [
                'title' => 'Event Terjadwal Admin',
                'category' => 'WORKSHOP',
                'event_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
                'start_time' => '10:00',
                'end_time' => '13:00',
                'location' => 'Lantai 3',
                'quota' => 40,
                'description' => 'Workshop terjadwal',
                'registration_opens_at' => $opensAt,
                'registration_closes_at' => $closesAt,
            ]);

        $response->assertRedirect(route('admin.events.index'));
        $createdEvent = Event::where('title', 'Event Terjadwal Admin')->first();
        $this->assertNotNull($createdEvent);
        $this->assertNotNull($createdEvent->registration_opens_at);
        $this->assertNotNull($createdEvent->registration_closes_at);

        // Test update
        $newClosesAt = Carbon::now()->addDays(6)->format('Y-m-d\TH:i');
        $updateResp = $this->withSession($this->adminSession())
            ->put(route('admin.events.update', $createdEvent->id), [
                'title' => 'Event Terjadwal Diperbarui',
                'category' => 'WORKSHOP',
                'status' => 'UPCOMING',
                'event_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
                'start_time' => '10:00',
                'end_time' => '13:00',
                'location' => 'Lantai 3',
                'quota' => 45,
                'description' => 'Workshop terjadwal update',
                'registration_opens_at' => $opensAt,
                'registration_closes_at' => $newClosesAt,
            ]);

        $updateResp->assertRedirect(route('admin.events.index'));
        $createdEvent->refresh();
        $this->assertEquals('Event Terjadwal Diperbarui', $createdEvent->title);
        $this->assertEquals(Carbon::parse($newClosesAt)->format('Y-m-d H:i'), $createdEvent->registration_closes_at->format('Y-m-d H:i'));
    }

    public function test_views_render_countdown_elements(): void
    {
        $eventUpcoming = Event::create([
            'title' => 'Event Segera Hadir',
            'slug' => 'event-segera-hadir',
            'category' => 'KOMUNITAS',
            'description' => 'Event seru segera hadir di Yogya Karawang',
            'event_date' => Carbon::now()->addDays(7),
            'start_time' => '10:00',
            'end_time' => '13:00',
            'location' => 'Lantai 1',
            'quota' => 50,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
            'registration_opens_at' => Carbon::now()->addDays(2),
            'registration_closes_at' => Carbon::now()->addDays(6),
        ]);

        // Home page test
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('data-countdown', false);
        $homeResponse->assertSee('Segera Dibuka');

        // Show page for upcoming event
        $showUpcomingResponse = $this->get(route('events.show', $eventUpcoming->slug));
        $showUpcomingResponse->assertStatus(200);
        $showUpcomingResponse->assertSee('Pendaftaran Belum Dibuka');
        $showUpcomingResponse->assertSee('countdown-days');
        $showUpcomingResponse->assertSee('countdown-hours');
        $showUpcomingResponse->assertSee('countdown-minutes');
        $showUpcomingResponse->assertSee('countdown-seconds');

        // Admin events list view
        $adminResponse = $this->withSession($this->adminSession())
            ->get(route('admin.events.index'));
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('Segera Buka');
        $adminResponse->assertSee('data-countdown', false);

        // Wadah Event view (red box with timer controls)
        $wadahResponse = $this->withSession($this->adminSession())
            ->get(route('admin.registrations.index', ['event_id' => $eventUpcoming->id]));
        $wadahResponse->assertStatus(200);
        $wadahResponse->assertSee('Timer & Jadwal Otomatis', false);
        $wadahResponse->assertSee('wadah_timer_toggle');
        $wadahResponse->assertSee('Timer Aktif');
        $wadahResponse->assertSee('Simpan Pengaturan Timer');
    }

    public function test_admin_can_quick_schedule_and_toggle_timer_from_wadah(): void
    {
        $event = Event::create([
            'title' => 'Event Wadah Timer Test',
            'slug' => 'event-wadah-timer-test',
            'category' => 'WORKSHOP',
            'description' => 'Test timer di wadah',
            'event_date' => Carbon::now()->addDays(5),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'location' => 'Lantai 2',
            'quota' => 30,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
        ]);

        $opensAt = Carbon::now()->addDays(1)->format('Y-m-d\TH:i');
        $closesAt = Carbon::now()->addDays(4)->format('Y-m-d\TH:i');

        // 1. Save timer dates from Wadah
        $saveResp = $this->withSession($this->adminSession())
            ->post(route('admin.events.quick_schedule', $event->id), [
                'action' => 'save_dates',
                'registration_opens_at' => $opensAt,
                'registration_closes_at' => $closesAt,
            ]);

        $saveResp->assertSessionHas('success');
        $event->refresh();
        $this->assertNotNull($event->registration_opens_at);
        $this->assertNotNull($event->registration_closes_at);
        $this->assertEquals('UPCOMING_OPEN', $event->registration_state);

        // 2. Toggle timer OFF from Wadah
        $toggleOffResp = $this->withSession($this->adminSession())
            ->post(route('admin.events.quick_schedule', $event->id), [
                'action' => 'toggle',
                'timer_enabled' => 0,
            ]);

        $toggleOffResp->assertSessionHas('info');
        $event->refresh();
        $this->assertNull($event->registration_opens_at);
        $this->assertNull($event->registration_closes_at);
        $this->assertEquals('OPEN', $event->registration_state);
        $this->assertTrue($event->is_registration_open);

        // 3. Reset timer action
        $event->update([
            'registration_opens_at' => Carbon::now()->addDay(),
        ]);
        $resetResp = $this->withSession($this->adminSession())
            ->post(route('admin.events.quick_schedule', $event->id), [
                'action' => 'reset',
            ]);
        $resetResp->assertSessionHas('info');
        $event->refresh();
        $this->assertNull($event->registration_opens_at);
    }
}
