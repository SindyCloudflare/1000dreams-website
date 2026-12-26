<?php

namespace Database\Factories\Hotel;

use App\Models\Hotel\Room;
use App\Models\Hotel\RoomFacility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RoomFacility>
 */
class RoomFacilityFactory extends Factory
{
    protected $model = RoomFacility::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'room_id' => Room::factory(),
            'title' => fake()->words(3, true),
            'description' => fake()->sentence(10),
            'image' => null,
            'image_url' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=85',
            'image_alt' => 'Room facility at 1000 Dream Bungalow',
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }
}
