<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\FilamentPanel;
use App\Enums\Role;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
        ];
    }

    public function canAccessPanel(\Filament\Panel $panel): bool
    {
        // Super admin can access all panels across domain
        if ($this->role === Role::SuperAdmin) {
            return true;
        }

        // Hotel role can only access hotel panel
        // Restaurant role can only access restaurant panel
        return match ($panel->getId()) {
            FilamentPanel::HotelPanelId->value => $this->role === Role::Hotel,
            FilamentPanel::RestaurantPanelId->value => $this->role === Role::Restaurant,
            default => false,
        };
    }
}
