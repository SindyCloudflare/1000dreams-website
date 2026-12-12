<?php

namespace Database\Factories\Restaurant;

use App\Models\Restaurant\StorySlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StorySlide>
 */
class StorySlideFactory extends Factory
{
    protected $model = StorySlide::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'image' => null,
            'image_url' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1400&q=85',
            'image_alt' => $this->faker->sentence(5),
            'caption' => $this->faker->sentence(4),
            'sort_order' => $this->faker->numberBetween(1, 10),
            'is_active' => true,
        ];
    }
}
