<?php

namespace App\Models\Hotel;

use App\Enums\HotelHomeSection;
use Database\Factories\Hotel\HomeSectionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'section',
    'title',
    'eyebrow',
    'body',
    'image',
    'image_url',
    'image_alt',
    'link_url',
    'link_label',
    'sort_order',
    'is_active',
    'config',
])]
class HomeSection extends Model
{
    /** @use HasFactory<HomeSectionFactory> */
    use HasFactory;

    protected $table = 'home_sections';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'section' => HotelHomeSection::class,
            'is_active' => 'boolean',
            'config' => 'array',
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

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeForSection(Builder $query, HotelHomeSection $section): Builder
    {
        return $query->where('section', $section->value);
    }

    public function resolvedImageUrl(): string
    {
        if (filled($this->image)) {
            if (str_starts_with($this->image, 'http')) {
                return $this->image;
            }

            return Storage::disk('public')->url($this->image);
        }

        return $this->image_url ?: 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1400&q=85';
    }
}
