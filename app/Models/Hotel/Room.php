<?php

namespace App\Models\Hotel;

use Database\Factories\Hotel\RoomFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'collection_label',
    'name',
    'description',
    'image',
    'image_url',
    'image_alt',
    'cta_label',
    'cta_url',
    'sort_order',
    'is_active',
])]
class Room extends Model
{
    /** @use HasFactory<RoomFactory> */
    use HasFactory;

    protected $table = 'hotel_rooms';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<RoomFacility, $this>
     */
    public function facilities(): HasMany
    {
        return $this->hasMany(RoomFacility::class, 'room_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * @return HasMany<RoomFacility, $this>
     */
    public function activeFacilities(): HasMany
    {
        return $this->facilities()->where('is_active', true);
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

    public function resolvedImageUrl(): string
    {
        if (filled($this->image)) {
            if (str_starts_with($this->image, 'http')) {
                return $this->image;
            }

            return Storage::disk('public')->url($this->image);
        }

        return $this->image_url ?: 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=85';
    }
}
