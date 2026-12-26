<?php

namespace Database\Factories\Hotel;

use App\Enums\HotelHomeSection;
use App\Models\Hotel\HomeSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HomeSection>
 */
class HomeSectionFactory extends Factory
{
    protected $model = HomeSection::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'section' => HotelHomeSection::Experiences,
            'title' => fake()->sentence(3),
            'eyebrow' => null,
            'body' => fake()->sentence(10),
            'image' => null,
            'image_url' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1400&q=85',
            'image_alt' => 'Home section image at 1000 Dream Bungalow',
            'link_url' => null,
            'link_label' => null,
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
            'config' => [],
        ];
    }
}
