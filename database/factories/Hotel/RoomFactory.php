<?php

namespace Database\Factories\Hotel;

use App\Models\Hotel\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    protected $model = Room::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'collection_label' => 'ROOM COLLECTION · 0'.fake()->numberBetween(1, 9),
            'name' => 'Bungalow '.fake()->unique()->word(),
            'description' => fake()->sentence(10),
            'image' => null,
            'image_url' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=85',
            'image_alt' => 'Warm bungalow room interior',
            'cta_label' => 'Enquire about this room',
            'cta_url' => null,
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }
}
