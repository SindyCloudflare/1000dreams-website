<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\MenuItem;
use App\Models\Restaurant\StorySlide;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $host = request()->getHttpHost();

        $xml = Cache::remember("seo:restaurant:sitemap:{$host}", now()->addHour(), function (): string {
            $latestMenuUpdate = MenuItem::query()->active()->max('updated_at');
            $latestSlideUpdate = StorySlide::query()->active()->max('updated_at');

            $homeLastMod = collect([$latestMenuUpdate, $latestSlideUpdate])
                ->filter()
                ->max();

            $urls = [
                [
                    'loc' => route('restaurant.home'),
                    'lastmod' => $homeLastMod ? Carbon::parse($homeLastMod)->toAtomString() : now()->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '1.0',
                ],
            ];

            return view('seo.sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /manage',
            '',
            'Sitemap: '.route('restaurant.sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function llms(): Response
    {
        $host = request()->getHttpHost();

        $content = Cache::remember("seo:restaurant:llms:{$host}", now()->addHour(), function (): string {
            $menuItems = MenuItem::query()->active()->ordered()->with(['variants' => fn ($q) => $q->active()->ordered()])->get();

            $lines = [
                '# 1000 Dream Restaurant',
                '',
                '> Dining & culinary experience in Lovina, North Bali, Indonesia.',
                '',
                '## Key Pages',
                '- [Home]('.route('restaurant.home').'): Story gallery, menu highlights, and restaurant details.',
                '',
                '## Menu Highlights',
            ];

            foreach ($menuItems as $item) {
                $desc = $item->description ? ': '.$item->description : '';
                $lines[] = '- **'.$item->name.'**'.$desc;
            }

            return implode("\n", $lines)."\n";
        });

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
