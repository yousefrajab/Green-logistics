<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'driver',
            'phone' => '0599123456',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_donor_registration_requires_organization_details(): void
    {
        $response = $this->post('/register', [
            'name' => 'Hotel Test',
            'email' => 'hotel@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'donor',
            'phone' => '0599123456',
            'organization_name' => 'فندق الاختبار',
            'address' => 'عنوان الفندق',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertDatabaseHas('users', [
            'email' => 'hotel@example.com',
            'role' => 'donor',
            'status' => 'pending_verification',
        ]);
    }

    public function test_driver_is_active_immediately_upon_registration(): void
    {
        $this->post('/register', [
            'name' => 'Driver Test',
            'email' => 'driver@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'driver',
            'phone' => '0599123456',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'driver@example.com',
            'status' => 'active',
        ]);
    }

    public function test_donor_registration_stays_pending_until_admin_approval(): void
    {
        $this->post('/register', [
            'name' => 'Hotel Test',
            'email' => 'hotel2@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'donor',
            'phone' => '0599123456',
            'organization_name' => 'فندق الاختبار',
            'address' => 'عنوان الفندق',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'hotel2@example.com',
            'status' => 'pending_verification',
        ]);
    }
}

