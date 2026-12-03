<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventRegistrationAuthTest extends TestCase
{
    use RefreshDatabase;

    private function createOpenEvent(): Event
    {
        return Event::create([
            'title' => 'Senam Sehat Yogya',
            'slug' => 'senam-sehat-yogya',
            'category' => 'OLAHRAGA',
            'description' => 'Deskripsi event senam',
            'event_date' => Carbon::now()->addDays(3),
            'start_time' => '06:30',
            'end_time' => '09:00',
            'location' => 'Parkir Timur',
            'quota' => 100,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
            'registration_opens_at' => Carbon::now()->subDay(),
            'registration_closes_at' => Carbon::now()->addDays(2),
        ]);
    }

    public function test_guest_sees_login_prompt_instead_of_registration_form(): void
    {
        $event = $this->createOpenEvent();

        $response = $this->get(route('events.show', $event->slug));

        $response->assertOk();
        $response->assertSee('Masuk untuk Mendaftar');
        $response->assertSee('Masuk dengan Google');
        $response->assertDontSee('Daftar & Terbitkan E-Tiket');
    }

    public function test_guest_cannot_post_registration_and_is_redirected_to_login(): void
    {
        $event = $this->createOpenEvent();

        $response = $this->post(route('events.register', $event->slug), [
            'name' => 'Peserta Anonim',
            'phone' => '081234567890',
        ]);

        $response->assertRedirect(route('user.google.redirect'));
        $this->assertDatabaseMissing('registrations', [
            'event_id' => $event->id,
        ]);
    }

    public function test_authenticated_user_sees_registration_form_with_locked_email(): void
    {
        $event = $this->createOpenEvent();
        $user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@gmail.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($user)->get(route('events.show', $event->slug));

        $response->assertOk();
        $response->assertSee('Daftar & Terbitkan E-Tiket', false);
        $response->assertSee('budi.santoso@gmail.com');
        $response->assertSee('Email dikunci sesuai akun login');
    }

    public function test_authenticated_user_can_register_and_email_is_locked_to_auth_user(): void
    {
        $event = $this->createOpenEvent();
        $user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@gmail.com',
            'password' => bcrypt('password'),
        ]);

        // Even if user sends a different email in post payload, controller uses auth()->user()->email
        $response = $this->actingAs($user)->post(route('events.register', $event->slug), [
            'name' => 'Budi Santoso',
            'email' => 'fake_email@hacker.com',
            'phone' => '081234567890',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('participants', [
            'email' => 'budi.santoso@gmail.com',
            'name' => 'Budi Santoso',
        ]);
        $this->assertDatabaseMissing('participants', [
            'email' => 'fake_email@hacker.com',
        ]);
    }
}
