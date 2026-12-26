<?php

namespace App\Http\Controllers\Restaurant;

use App\Enums\RestaurantHomeSection;
use App\Http\Controllers\Controller;
use App\Models\Restaurant\HomeSection;
use App\Models\Restaurant\MenuItem;
use App\Models\Restaurant\StorySlide;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('restaurant.home', [
            'heroSlides' => HomeSection::forSection(RestaurantHomeSection::Hero)->active()->ordered()->get(),
            'momentItems' => HomeSection::forSection(RestaurantHomeSection::Moments)->active()->ordered()->get(),
            'storySlides' => StorySlide::query()->active()->ordered()->get(),
            'menuItems' => MenuItem::query()
                ->active()
                ->ordered()
                ->with(['activeVariants'])
                ->get(),
        ]);
    }
}
