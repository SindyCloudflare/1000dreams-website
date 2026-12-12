<?php

namespace App\Filament\Hotel\Resources\Contacts;

use App\Filament\Hotel\Resources\Contacts\Pages\CreateContact;
use App\Filament\Hotel\Resources\Contacts\Pages\EditContact;
use App\Filament\Hotel\Resources\Contacts\Pages\ListContacts;
use App\Filament\Hotel\Resources\Contacts\Schemas\ContactForm;
use App\Filament\Hotel\Resources\Contacts\Tables\ContactsTable;
use App\Models\Hotel\Contact;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhone;

    protected static string|UnitEnum|null $navigationGroup = 'Website Content';

    protected static ?string $navigationLabel = 'Contact';

    protected static ?string $modelLabel = 'Contact Info';

    protected static ?string $pluralModelLabel = 'Contact Info';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'contact_title';

    public static function canCreate(): bool
    {
        return Contact::query()->doesntExist();
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return ContactForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContactsTable::configure($table);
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
            'index' => ListContacts::route('/'),
            'create' => CreateContact::route('/create'),
            'edit' => EditContact::route('/{record}/edit'),
        ];
    }
}
