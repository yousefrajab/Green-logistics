<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_donor_can_publish_a_listing(): void
    {
        $donor = User::factory()->donor()->create();

        $response = $this->actingAs($donor)->post('/listings', [
            'title' => 'وجبات فائضة',
            'description' => 'وصف الوجبة',
            'quantity' => '20 وجبة',
            'category' => 'cooked',
            'expiry_time' => now()->addDay()->format('Y-m-d H:i:s'),
            'address' => 'عنوان تجريبي',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('listings', [
            'title' => 'وجبات فائضة',
            'user_id' => $donor->id,
            'status' => 'available',
        ]);
    }

    public function test_non_donor_cannot_publish_a_listing(): void
    {
        $receiver = User::factory()->receiver()->create();

        $response = $this->actingAs($receiver)->post('/listings', [
            'title' => 'وجبات فائضة',
            'quantity' => '20 وجبة',
            'category' => 'cooked',
            'expiry_time' => now()->addDay()->format('Y-m-d H:i:s'),
            'address' => 'عنوان تجريبي',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseMissing('listings', ['title' => 'وجبات فائضة']);
    }

    public function test_receiver_can_reserve_an_available_listing(): void
    {
        $listing = Listing::factory()->create();
        $receiver = User::factory()->receiver()->create();

        $response = $this->actingAs($receiver)->post("/listings/{$listing->id}/reserve");

        $response->assertRedirect(route('dashboard'));
        $listing->refresh();
        $this->assertSame('reserved', $listing->status);
        $this->assertSame($receiver->id, $listing->receiver_id);
        $this->assertNotNull($listing->verification_code);
    }

    public function test_reserving_an_already_reserved_listing_fails(): void
    {
        $listing = Listing::factory()->reserved()->create();
        $anotherReceiver = User::factory()->receiver()->create();

        $response = $this->actingAs($anotherReceiver)->post("/listings/{$listing->id}/reserve");

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $listing->refresh();
        $this->assertNotSame($anotherReceiver->id, $listing->receiver_id);
    }

    public function test_driver_can_accept_a_reserved_listing(): void
    {
        $listing = Listing::factory()->reserved()->create();
        $driver = User::factory()->driver()->create();

        $response = $this->actingAs($driver)->post("/listings/{$listing->id}/accept-delivery");

        $response->assertRedirect(route('dashboard'));
        $listing->refresh();
        $this->assertSame($driver->id, $listing->driver_id);
    }

    public function test_full_delivery_lifecycle_reaches_completed_status(): void
    {
        $donor = User::factory()->donor()->create();
        $receiver = User::factory()->receiver()->create();
        $driver = User::factory()->driver()->create();

        $listing = Listing::factory()->for($donor, 'user')->create();

        $this->actingAs($receiver)->post("/listings/{$listing->id}/reserve");
        $listing->refresh();

        $this->actingAs($driver)->post("/listings/{$listing->id}/accept-delivery");
        $listing->refresh();
        $this->assertSame($driver->id, $listing->driver_id);

        $this->actingAs($driver)->post("/listings/{$listing->id}/pickup-delivery");
        $listing->refresh();
        $this->assertSame('picked_up', $listing->status);

        // رمز خاطئ يجب أن يفشل ولا يكمل الطلب
        $wrongCode = $this->actingAs($driver)->post("/listings/{$listing->id}/complete-delivery", [
            'verification_code' => $listing->verification_code + 1,
        ]);
        $wrongCode->assertSessionHas('error');
        $listing->refresh();
        $this->assertSame('picked_up', $listing->status);

        $this->actingAs($driver)->post("/listings/{$listing->id}/complete-delivery", [
            'verification_code' => $listing->verification_code,
        ]);
        $listing->refresh();
        $this->assertSame('completed', $listing->status);
    }

    public function test_other_driver_cannot_pickup_or_complete_someone_elses_delivery(): void
    {
        $listing = Listing::factory()->pickedUp()->create();
        $intruder = User::factory()->driver()->create();

        $response = $this->actingAs($intruder)->post("/listings/{$listing->id}/complete-delivery", [
            'verification_code' => $listing->verification_code,
        ]);

        $response->assertSessionHas('error');
        $listing->refresh();
        $this->assertSame('picked_up', $listing->status);
    }
}
