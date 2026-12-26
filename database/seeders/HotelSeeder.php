<?php

namespace Database\Seeders;

use App\Enums\HotelHomeSection;
use App\Models\Hotel\Contact;
use App\Models\Hotel\GalleryItem;
use App\Models\Hotel\HomeSection;
use App\Models\Hotel\Room;
use App\Models\Hotel\RoomFacility;
use Illuminate\Database\Seeder;

class HotelSeeder extends Seeder
{
    /**
     * Seed the initial hotel rooms, gallery items, contact info, and home sections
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
            $roomModel = Room::query()->updateOrCreate(
                ['name' => $room['name']],
                $room,
            );

            $facilities = [
                [
                    'title' => 'King-size wooden bed',
                    'description' => 'Handcrafted teak bed dressed in breathable cotton linens for restful island sleep.',
                    'image_url' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=85',
                    'image_alt' => 'King-size wooden bed with soft linens',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'title' => 'Private garden terrace',
                    'description' => 'A shaded outdoor seating nook surrounded by tropical palms for slow mornings.',
                    'image_url' => 'https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?auto=format&fit=crop&w=900&q=85',
                    'image_alt' => 'Private terrace overlooking tropical garden',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
            ];

            foreach ($facilities as $facility) {
                RoomFacility::query()->updateOrCreate(
                    ['room_id' => $roomModel->id, 'sort_order' => $facility['sort_order']],
                    $facility,
                );
            }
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

        // Home sections (hero slideshow, experiences, story, features, offer)
        $homeSections = [
            // Hero slides
            [
                'section' => HotelHomeSection::Hero->value,
                'title' => 'A quieter<br/><em>edge of the sea.</em>',
                'eyebrow' => 'A QUIETER CORNER OF NORTH BALI',
                'body' => 'A peaceful coastal hideaway shaped by warm Balinese hospitality, gentle ocean days and thoughtful dining.',
                'image_url' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=2200&q=88',
                'image_alt' => 'Ocean waves along the coast of Bali',
                'link_url' => '#experiences',
                'link_label' => 'Discover our place',
                'sort_order' => 1,
                'is_active' => true,
                'config' => [],
            ],
            // Experience cards
            [
                'section' => HotelHomeSection::Experiences->value,
                'title' => 'Find your own<br/><em>island rhythm.</em>',
                'eyebrow' => 'EXPLORE 1000 DREAM',
                'body' => 'From restful bungalow stays to little adventures around Lovina, discover the experiences waiting for you in North Bali.',
                'image_url' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=85',
                'image_alt' => 'Warm tropical bungalow bedroom',
                'link_url' => route('hotel.rooms'),
                'link_label' => 'View room types',
                'sort_order' => 1,
                'is_active' => true,
                'config' => [],
            ],
            [
                'section' => HotelHomeSection::Experiences->value,
                'title' => 'Little moments,<br/><em>lovely memories.</em>',
                'eyebrow' => 'EXPLORE 1000 DREAM',
                'body' => 'Discover simple ways to enjoy your time at 1000 Dream Bungalow and around the Lovina coast.',
                'image_url' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=85',
                'image_alt' => 'Outdoor activities and experiences in Bali',
                'link_url' => '#activities',
                'link_label' => 'Explore activities',
                'sort_order' => 2,
                'is_active' => true,
                'config' => [],
            ],
            // Story
            [
                'section' => HotelHomeSection::Story->value,
                'title' => 'Find your place in the sun.',
                'eyebrow' => 'A PLACE TO FEEL AT HOME',
                'body' => 'Set along the peaceful coast of Lovina, 1000 Dream Bungalow brings together warm Balinese hospitality, relaxed stays and thoughtful dining. Come for a little escape, stay for the moments that make it memorable.',
                'image_url' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1400&q=85',
                'image_alt' => 'A calm and welcoming bungalow room',
                'link_url' => '#location',
                'link_label' => 'A little about us',
                'sort_order' => 1,
                'is_active' => true,
                'config' => [],
            ],
            // Features
            [
                'section' => HotelHomeSection::Features->value,
                'title' => 'Comfortable stays',
                'eyebrow' => null,
                'body' => 'Unwind in a relaxed setting made for rest.',
                'image_url' => null,
                'image_alt' => null,
                'link_url' => null,
                'link_label' => null,
                'sort_order' => 1,
                'is_active' => true,
                'config' => ['icon' => '⌂'],
            ],
            [
                'section' => HotelHomeSection::Features->value,
                'title' => 'Thoughtful dining',
                'eyebrow' => null,
                'body' => 'Good food and easy moments around the table.',
                'image_url' => null,
                'image_alt' => null,
                'link_url' => null,
                'link_label' => null,
                'sort_order' => 2,
                'is_active' => true,
                'config' => ['icon' => '✳'],
            ],
            [
                'section' => HotelHomeSection::Features->value,
                'title' => 'Coastal moments',
                'eyebrow' => null,
                'body' => 'Enjoy the gentle pace of North Bali.',
                'image_url' => null,
                'image_alt' => null,
                'link_url' => null,
                'link_label' => null,
                'sort_order' => 3,
                'is_active' => true,
                'config' => ['icon' => '≈'],
            ],
            [
                'section' => HotelHomeSection::Features->value,
                'title' => 'Lovina location',
                'eyebrow' => null,
                'body' => 'A peaceful base to discover the north coast.',
                'image_url' => null,
                'image_alt' => null,
                'link_url' => null,
                'link_label' => null,
                'sort_order' => 4,
                'is_active' => true,
                'config' => ['icon' => '⌖'],
            ],
            // Offer
            [
                'section' => HotelHomeSection::Offer->value,
                'title' => 'Make a little more room for slow days.',
                'eyebrow' => 'MAKE TIME FOR YOURSELF',
                'body' => 'Planning a longer escape? Get in touch with our team and let us help you plan your stay.',
                'image_url' => 'https://images.unsplash.com/photo-1575429198097-0414ec08e8cd?auto=format&fit=crop&w=1400&q=85',
                'image_alt' => 'A peaceful pool surrounded by tropical greenery',
                'link_url' => null,
                'link_label' => 'Enquire with us',
                'sort_order' => 1,
                'is_active' => true,
                'config' => [],
            ],
        ];

        foreach ($homeSections as $section) {
            HomeSection::query()->updateOrCreate(
                ['section' => $section['section'], 'sort_order' => $section['sort_order']],
                $section,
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
