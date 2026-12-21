<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\MenuItem;
use App\Models\Restaurant\StorySlide;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('restaurant.home', [
            'storySlides' => StorySlide::query()->active()->ordered()->get(),
            'menuItems' => MenuItem::query()
                ->active()
                ->ordered()
                ->with(['activeVariants'])
                ->get(),
        ]);
    }
}
