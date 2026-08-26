<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_approve_a_pending_user(): void
    {
        $admin = User::factory()->admin()->create();
        $pendingUser = User::factory()->pendingVerification()->create();

        $response = $this->actingAs($admin)->post("/admin/users/{$pendingUser->id}/approve");

        $response->assertRedirect(route('dashboard'));
        $this->assertSame('active', $pendingUser->fresh()->status);
    }

    public function test_admin_can_reject_a_user(): void
    {
        $admin = User::factory()->admin()->create();
        $pendingUser = User::factory()->pendingVerification()->create();

        $response = $this->actingAs($admin)->post("/admin/users/{$pendingUser->id}/reject");

        $response->assertRedirect(route('dashboard'));
        $this->assertSame('suspended', $pendingUser->fresh()->status);
    }

    public function test_non_admin_cannot_approve_users(): void
    {
        $donor = User::factory()->donor()->create();
        $pendingUser = User::factory()->pendingVerification()->create();

        $response = $this->actingAs($donor)->post("/admin/users/{$pendingUser->id}/approve");

        $response->assertForbidden();
        $this->assertSame('pending_verification', $pendingUser->fresh()->status);
    }

    public function test_admin_can_update_a_users_status_directly(): void
    {
        $admin = User::factory()->admin()->create();
        $activeUser = User::factory()->donor()->create();

        $response = $this->actingAs($admin)->post("/admin/users/{$activeUser->id}/update-status", [
            'status' => 'suspended',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertSame('suspended', $activeUser->fresh()->status);
    }

    public function test_update_status_rejects_invalid_values(): void
    {
        $admin = User::factory()->admin()->create();
        $activeUser = User::factory()->donor()->create();

        $response = $this->actingAs($admin)->post("/admin/users/{$activeUser->id}/update-status", [
            'status' => 'not_a_real_status',
        ]);

        $response->assertSessionHasErrors('status');
    }
}

