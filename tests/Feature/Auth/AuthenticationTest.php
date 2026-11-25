<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('user.tickets.index', absolute: false));
    }

    public function test_technicians_are_redirected_to_their_tasks_after_login(): void
    {
        $technician = User::factory()->create(['role' => 'technician']);

        $response = $this->post('/login', [
            'email' => $technician->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('technician.tickets.index', absolute: false));
    }

    public function test_technician_login_ignores_intended_dashboard_url(): void
    {
        $technician = User::factory()->create(['role' => 'technician']);

        $this->get('/dashboard');

        $response = $this->post('/login', [
            'email' => $technician->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('technician.tickets.index', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
