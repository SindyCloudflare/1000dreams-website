<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\Hotel\Contact;
use App\Models\Hotel\GalleryItem;
use App\Models\Hotel\Room;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $host = request()->getHttpHost();

        $xml = Cache::remember("seo:hotel:sitemap:{$host}", now()->addHour(), function (): string {
            $latestRoomUpdate = Room::query()->active()->max('updated_at');
            $latestGalleryUpdate = GalleryItem::query()->active()->max('updated_at');
            $latestContactUpdate = Contact::query()->max('updated_at');

            $homeLastMod = collect([$latestRoomUpdate, $latestGalleryUpdate, $latestContactUpdate])
                ->filter()
                ->max();

            $urls = [
                [
                    'loc' => route('hotel.home'),
                    'lastmod' => $homeLastMod ? Carbon::parse($homeLastMod)->toAtomString() : now()->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '1.0',
                ],
                [
                    'loc' => route('hotel.rooms'),
                    'lastmod' => $latestRoomUpdate ? Carbon::parse($latestRoomUpdate)->toAtomString() : now()->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.9',
                ],
            ];

            foreach (Room::query()->active()->ordered()->with(['activeFacilities'])->get() as $room) {
                $latestFacilityUpdate = $room->activeFacilities->max('updated_at');
                $roomLastMod = collect([$room->updated_at, $latestFacilityUpdate])->filter()->max();

                $urls[] = [
                    'loc' => route('hotel.room', $room),
                    'lastmod' => $roomLastMod ? Carbon::parse($roomLastMod)->toAtomString() : now()->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }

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
            'Sitemap: '.route('hotel.sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function llms(): Response
    {
        $host = request()->getHttpHost();

        $content = Cache::remember("seo:hotel:llms:{$host}", now()->addHour(), function (): string {
            $rooms = Room::query()->active()->ordered()->get();
            $contact = Contact::query()->first();

            $lines = [
                '# 1000 Dream Bungalow',
                '',
                '> Boutique bungalow hotel in Lovina, North Bali, Indonesia.',
                '',
                '## Key Pages',
                '- [Home]('.route('hotel.home').'): Overview, atmosphere, Little Moments gallery, and location.',
                '- [Rooms]('.route('hotel.rooms').'): Available bungalow rooms, facilities, and booking details.',
                '',
                '## Rooms',
            ];

            foreach ($rooms as $room) {
                $summary = $room->short_description ? ': '.$room->short_description : '';
                $lines[] = '- **'.$room->name.'**'.$summary;
            }

            if ($contact) {
                $lines[] = '';
                $lines[] = '## Contact';
                if (filled($contact->address)) {
                    $lines[] = '- Address: '.$contact->address;
                }
                if (filled($contact->whatsapp_number)) {
                    $lines[] = '- WhatsApp: +'.$contact->whatsapp_number;
                }
                if (filled($contact->email)) {
                    $lines[] = '- Email: '.$contact->email;
                }
            }

            return implode("\n", $lines)."\n";
        });

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
