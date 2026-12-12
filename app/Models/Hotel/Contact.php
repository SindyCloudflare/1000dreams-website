<?php

namespace App\Models\Hotel;

use Database\Factories\Hotel\ContactFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'whatsapp_number',
    'phone',
    'email',
    'location_eyebrow',
    'location_title',
    'address',
    'google_maps_url',
    'google_maps_embed_url',
    'contact_eyebrow',
    'contact_title',
    'contact_cta_label',
    'is_active',
])]
class Contact extends Model
{
    /** @use HasFactory<ContactFactory> */
    use HasFactory;

    protected $table = 'hotel_contacts';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function whatsappUrl(): string
    {
        $digits = preg_replace('/\D+/', '', $this->whatsapp_number) ?? '';

        return 'https://wa.me/'.$digits;
    }
}
