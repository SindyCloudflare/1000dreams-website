<?php

namespace App\Filament\Hotel\Resources\Rooms\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RoomForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Room Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('collection_label')
                            ->label('Collection Label')
                            ->placeholder('ROOM COLLECTION · 01')
                            ->maxLength(255),
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('cta_label')
                            ->label('CTA Label')
                            ->default('Enquire about this room')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('cta_url')
                            ->label('Custom CTA URL')
                            ->placeholder('Leave empty to link to #contact on Home')
                            ->url()
                            ->maxLength(255),
                    ]),
                Section::make('Media & Visibility')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('image')
                            ->label('Upload Image')
                            ->image()
                            ->disk('public')
                            ->directory('hotel/rooms')
                            ->visibility('public')
                            ->columnSpanFull(),
                        TextInput::make('image_url')
                            ->label('Fallback Image URL')
                            ->url()
                            ->maxLength(500)
                            ->helperText('Used when no local image is uploaded.'),
                        TextInput::make('image_alt')
                            ->label('Image Alt Text')
                            ->maxLength(255),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ]),
            ]);
    }
}
