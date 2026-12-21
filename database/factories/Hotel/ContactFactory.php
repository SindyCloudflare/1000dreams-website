<?php

namespace Database\Factories\Hotel;

use App\Models\Hotel\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contact>
 */
class ContactFactory extends Factory
{
    protected $model = Contact::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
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
        ];
    }
}
