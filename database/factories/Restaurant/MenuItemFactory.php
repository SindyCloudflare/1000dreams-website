<?php

namespace Database\Factories\Restaurant;

use App\Models\Restaurant\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MenuItem>
 */
class MenuItemFactory extends Factory
{
    protected $model = MenuItem::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_label' => '01 / SIGNATURE',
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->sentence(10),
            'price_label' => 'Ask for today’s price',
            'image' => null,
            'image_url' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&w=900&q=85',
            'image_alt' => $this->faker->sentence(4),
            'sort_order' => $this->faker->numberBetween(1, 10),
            'is_active' => true,
        ];
    }
}
