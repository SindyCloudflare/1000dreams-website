<?php

namespace App\Filament\Hotel\Resources\Users;

use App\Enums\Role;
use App\Filament\Hotel\Resources\Users\Pages\CreateUser;
use App\Filament\Hotel\Resources\Users\Pages\EditUser;
use App\Filament\Hotel\Resources\Users\Pages\ListUsers;
use App\Filament\Hotel\Resources\Users\Schemas\UserForm;
use App\Filament\Hotel\Resources\Users\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Administrasi';

    protected static ?string $navigationLabel = 'Pengguna';

    protected static ?string $modelLabel = 'Pengguna';

    protected static ?string $pluralModelLabel = 'Pengguna';

    protected static ?int $navigationSort = 10;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canAccess(): bool
    {
        return auth()->user()?->role === Role::SuperAdmin;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->role === Role::SuperAdmin
            && auth()->id() !== $record->getKey();
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->role === Role::SuperAdmin;
    }

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
