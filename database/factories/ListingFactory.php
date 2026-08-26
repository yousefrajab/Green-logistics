<?php

namespace Database\Factories;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
{
    protected $model = Listing::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->donor(),
            'title' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'quantity' => fake()->numberBetween(1, 50) . ' وجبة',
            'category' => fake()->randomElement(['cooked', 'dry', 'fresh']),
            'expiry_time' => now()->addDay(),
            'status' => 'available',
            'address' => fake()->address(),
            'latitude' => 31.5,
            'longitude' => 34.4667,
        ];
    }

    public function reserved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'reserved',
            'receiver_id' => User::factory()->receiver(),
            'verification_code' => rand(1000, 9999),
        ]);
    }

    public function pickedUp(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'picked_up',
            'receiver_id' => User::factory()->receiver(),
            'driver_id' => User::factory()->driver(),
            'verification_code' => rand(1000, 9999),
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'receiver_id' => User::factory()->receiver(),
            'driver_id' => User::factory()->driver(),
            'verification_code' => rand(1000, 9999),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'expired',
            'expiry_time' => now()->subDay(),
        ]);
    }
}
