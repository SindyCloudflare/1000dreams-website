<?php

namespace Database\Factories\Hotel;

use App\Models\Hotel\GalleryItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryItem>
 */
class GalleryItemFactory extends Factory
{
    protected $model = GalleryItem::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'eyebrow' => '0'.fake()->numberBetween(1, 9).' / COASTAL MOMENTS',
            'title' => fake()->sentence(3),
            'image' => null,
            'image_url' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1200&q=85',
            'image_alt' => 'Coastal moment at 1000 Dream Bungalow',
            'is_featured' => false,
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }
}
