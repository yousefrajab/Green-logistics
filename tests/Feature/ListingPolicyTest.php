<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_owner_can_edit_an_available_listing(): void
    {
        $owner = User::factory()->donor()->create();
        $stranger = User::factory()->donor()->create();
        $listing = Listing::factory()->for($owner, 'user')->create();

        $this->actingAs($owner)->get("/listings/{$listing->id}/edit")->assertOk();
        $this->actingAs($stranger)->get("/listings/{$listing->id}/edit")->assertRedirect(route('dashboard'));
    }

    public function test_owner_cannot_edit_a_completed_listing(): void
    {
        $owner = User::factory()->donor()->create();
        $listing = Listing::factory()->for($owner, 'user')->completed()->create();

        $this->actingAs($owner)->get("/listings/{$listing->id}/edit")->assertRedirect(route('dashboard'));
    }

    public function test_only_owner_can_delete_before_pickup(): void
    {
        $owner = User::factory()->donor()->create();
        $stranger = User::factory()->donor()->create();
        $listing = Listing::factory()->for($owner, 'user')->create();

        $this->actingAs($stranger)->delete("/listings/{$listing->id}")->assertSessionHas('error');
        $this->assertModelExists($listing);

        $this->actingAs($owner)->delete("/listings/{$listing->id}")->assertRedirect(route('dashboard'));
        $this->assertModelMissing($listing);
    }

    public function test_cannot_delete_a_picked_up_listing(): void
    {
        $owner = User::factory()->donor()->create();
        $listing = Listing::factory()->for($owner, 'user')->pickedUp()->create();

        $this->actingAs($owner)->delete("/listings/{$listing->id}")->assertSessionHas('error');
        $this->assertModelExists($listing);
    }

    public function test_owner_and_receiver_can_cancel_a_reserved_listing(): void
    {
        $listing = Listing::factory()->reserved()->create();
        $owner = $listing->user;
        $receiver = $listing->receiver;

        $this->actingAs($receiver)->post("/listings/{$listing->id}/cancel")->assertRedirect(route('dashboard'));
        $listing->refresh();
        $this->assertSame('available', $listing->status);
        $this->assertNull($listing->receiver_id);
    }

    public function test_unrelated_user_cannot_cancel_a_reservation(): void
    {
        $listing = Listing::factory()->reserved()->create();
        $stranger = User::factory()->donor()->create();

        $this->actingAs($stranger)->post("/listings/{$listing->id}/cancel")->assertSessionHas('error');
        $listing->refresh();
        $this->assertSame('reserved', $listing->status);
    }

    public function test_only_participants_can_view_a_completed_receipt(): void
    {
        $listing = Listing::factory()->completed()->create();
        $owner = $listing->user;
        $receiver = $listing->receiver;
        $stranger = User::factory()->donor()->create();

        $this->actingAs($owner)->get("/listings/{$listing->id}/receipt")->assertOk();
        $this->actingAs($receiver)->get("/listings/{$listing->id}/receipt")->assertOk();
        $this->actingAs($stranger)->get("/listings/{$listing->id}/receipt")->assertForbidden();
    }

    public function test_receipt_unavailable_before_completion(): void
    {
        $listing = Listing::factory()->reserved()->create();
        $owner = $listing->user;

        $this->actingAs($owner)->get("/listings/{$listing->id}/receipt")->assertRedirect(route('dashboard'));
    }
}

