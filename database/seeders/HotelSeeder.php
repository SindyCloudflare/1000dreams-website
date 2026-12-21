<?php

namespace Database\Seeders;

use App\Models\Hotel\Contact;
use App\Models\Hotel\GalleryItem;
use App\Models\Hotel\Room;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    /**
     * Seed the initial hotel rooms, gallery items, and contact info
     * matching the static prototype defaults.
     */
    public function run(): void
    {
        $rooms = [
            [
                'collection_label' => 'ROOM COLLECTION · 01',
                'name' => 'Bungalow One',
                'description' => 'A welcoming room with a calm, natural atmosphere.',
                'image_url' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=85',
                'image_alt' => 'Bungalow room with warm wooden interior',
                'cta_label' => 'Enquire about this room',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'collection_label' => 'ROOM COLLECTION · 02',
                'name' => 'Bungalow Two',
                'description' => 'A restful space to enjoy a slower pace in Lovina.',
                'image_url' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=900&q=85',
                'image_alt' => 'Comfortable tropical guest room',
                'cta_label' => 'Enquire about this room',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'collection_label' => 'ROOM COLLECTION · 03',
                'name' => 'Bungalow Three',
                'description' => 'A comfortable hideaway for your North Bali escape.',
                'image_url' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=900&q=85',
                'image_alt' => 'Bright and elegant accommodation interior',
                'cta_label' => 'Enquire about this room',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($rooms as $room) {
            Room::query()->updateOrCreate(
                ['name' => $room['name']],
                $room,
            );
        }

        $galleryItems = [
            [
                'eyebrow' => '01 / COASTAL MOMENTS',
                'title' => 'Slow days by the sea',
                'image_url' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1200&q=85',
                'image_alt' => 'Relaxing by the ocean',
                'is_featured' => true,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'eyebrow' => '02 / OUTDOOR TIME',
                'title' => 'Enjoy the coast',
                'image_url' => 'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=900&q=85',
                'image_alt' => 'Tropical beach and ocean',
                'is_featured' => false,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'eyebrow' => '03 / GOOD FOOD',
                'title' => 'Dining together',
                'image_url' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=900&q=85',
                'image_alt' => 'Dining experience',
                'is_featured' => false,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'eyebrow' => '04 / EXPLORE LOVINA',
                'title' => 'Discover North Bali',
                'image_url' => 'https://images.unsplash.com/photo-1530789253388-582c481c54b0?auto=format&fit=crop&w=900&q=85',
                'image_alt' => 'Exploring a tropical destination',
                'is_featured' => false,
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($galleryItems as $item) {
            GalleryItem::query()->updateOrCreate(
                ['eyebrow' => $item['eyebrow']],
                $item,
            );
        }

        if (Contact::query()->doesntExist()) {
            Contact::query()->create([
                'whatsapp_number' => '6281339748844',
                'phone' => '+62 813-3974-8844',
                'email' => null,
                'location_eyebrow' => 'FIND YOUR WAY TO US',
                'location_title' => 'A little closer to <em>the sea.</em>',
                'address' => '1000 Dream Bungalow · Lovina, North Bali, Indonesia',
                'google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=1000%20Dream%20Bungalow%20Pemaron%20Lovina%20Bali',
                'google_maps_embed_url' => 'https://www.google.com/maps?q=1000%20Dream%20Bungalow%20Pemaron%20Lovina%20Bali&output=embed',
                'contact_eyebrow' => 'WE WOULD LOVE TO HEAR FROM YOU',
                'contact_title' => 'Your Lovina escape starts here.',
                'contact_cta_label' => 'Get in touch',
                'is_active' => true,
            ]);
        }
    }
}
