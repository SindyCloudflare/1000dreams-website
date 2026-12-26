<?php

namespace Database\Seeders;

use App\Enums\RestaurantHomeSection;
use App\Models\Restaurant\HomeSection;
use App\Models\Restaurant\MenuItem;
use App\Models\Restaurant\StorySlide;
use Illuminate\Database\Seeder;

class RestaurantSeeder extends Seeder
{
    /**
     * Seed the initial restaurant story slides, home sections, and menu items
     * matching the static prototype defaults.
     */
    public function run(): void
    {
        $slides = [
            [
                'caption' => 'A warm welcome, served daily.',
                'image_url' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1400&q=85',
                'image_alt' => 'Restaurant dining space with warm natural details',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'caption' => 'Fresh plates prepared to share.',
                'image_url' => 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1400&q=85',
                'image_alt' => 'Freshly prepared dishes arranged on a dining table',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'caption' => 'Unhurried evenings in Lovina.',
                'image_url' => 'https://images.unsplash.com/photo-1514933651103-005eec06c04b?auto=format&fit=crop&w=1400&q=85',
                'image_alt' => 'Cosy restaurant table setting in warm evening light',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            StorySlide::query()->updateOrCreate(
                ['caption' => $slide['caption']],
                $slide,
            );
        }

        $menuItems = [
            [
                'category_label' => '01 / SIGNATURE',
                'name' => 'Grilled Catch of the Day',
                'description' => 'Fresh fish, bright citrus and seasonal sides.',
                'price_label' => 'Ask for today’s price',
                'image_url' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&w=900&q=85',
                'image_alt' => 'Fresh grilled fish served with vegetables',
                'sort_order' => 1,
                'is_active' => true,
                'variants' => [
                    ['name' => 'Whole Grilled', 'price_label' => 'Ask for today’s price', 'sort_order' => 1, 'is_active' => true],
                    ['name' => 'Fillet Portion', 'price_label' => 'Ask for today’s price', 'sort_order' => 2, 'is_active' => true],
                ],
            ],
            [
                'category_label' => '02 / FRESH',
                'name' => 'Garden Fresh Bowl',
                'description' => 'Crisp greens, seasonal vegetables and a light dressing.',
                'price_label' => 'Ask for today’s price',
                'image_url' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=85',
                'image_alt' => 'Fresh salad bowl with colourful vegetables',
                'sort_order' => 2,
                'is_active' => true,
                'variants' => [
                    ['name' => 'Plant-Based', 'price_label' => null, 'sort_order' => 1, 'is_active' => true],
                    ['name' => 'With Grilled Chicken', 'price_label' => null, 'sort_order' => 2, 'is_active' => true],
                ],
            ],
            [
                'category_label' => '03 / FAVOURITE',
                'name' => 'Creamy Alfredo Pasta',
                'description' => 'Silky cream sauce, fresh herbs and parmesan.',
                'price_label' => 'Ask for today’s price',
                'image_url' => 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=900&q=85',
                'image_alt' => 'Pasta served with herbs and parmesan',
                'sort_order' => 3,
                'is_active' => true,
                'variants' => [],
            ],
            [
                'category_label' => '04 / DESSERT',
                'name' => 'Chocolate Delight',
                'description' => 'A rich little treat to end on a sweet note.',
                'price_label' => 'Ask for today’s price',
                'image_url' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=900&q=85',
                'image_alt' => 'Chocolate dessert served on a plate',
                'sort_order' => 4,
                'is_active' => true,
                'variants' => [],
            ],
        ];

        foreach ($menuItems as $itemData) {
            $variants = $itemData['variants'];
            unset($itemData['variants']);

            $menuItem = MenuItem::query()->updateOrCreate(
                ['name' => $itemData['name']],
                $itemData,
            );

            foreach ($variants as $variant) {
                $menuItem->variants()->updateOrCreate(
                    ['name' => $variant['name']],
                    $variant,
                );
            }
        }

        // Home sections (hero image, moments gallery)
        $homeSections = [
            // Hero image
            [
                'section' => RestaurantHomeSection::Hero->value,
                'image_url' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=2200&q=88',
                'image_alt' => 'Warmly lit restaurant dining room with tables set for dinner',
                'sort_order' => 1,
                'is_active' => true,
            ],
            // Moments gallery items
            [
                'section' => RestaurantHomeSection::Moments->value,
                'image_url' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=85',
                'image_alt' => 'Restaurant interior ready for guests',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'section' => RestaurantHomeSection::Moments->value,
                'image_url' => 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=900&q=85',
                'image_alt' => 'Freshly prepared food on a table',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'section' => RestaurantHomeSection::Moments->value,
                'image_url' => 'https://images.unsplash.com/photo-1514933651103-005eec06c04b?auto=format&fit=crop&w=900&q=85',
                'image_alt' => 'Cosy restaurant table setting',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'section' => RestaurantHomeSection::Moments->value,
                'image_url' => 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=900&q=85',
                'image_alt' => 'Fresh ingredients prepared for a meal',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'section' => RestaurantHomeSection::Moments->value,
                'image_url' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=900&q=85',
                'image_alt' => 'Restaurant dining room in warm evening light',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($homeSections as $section) {
            HomeSection::query()->updateOrCreate(
                ['section' => $section['section'], 'sort_order' => $section['sort_order']],
                $section,
            );
        }
    }
}
