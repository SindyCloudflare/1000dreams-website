<?php

namespace Database\Factories\Restaurant;

use App\Models\Restaurant\MenuItem;
use App\Models\Restaurant\MenuVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MenuVariant>
 */
class MenuVariantFactory extends Factory
{
    protected $model = MenuVariant::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'menu_item_id' => MenuItem::factory(),
            'name' => $this->faker->word(),
            'price_label' => null,
            'sort_order' => $this->faker->numberBetween(1, 5),
            'is_active' => true,
        ];
    }
}
