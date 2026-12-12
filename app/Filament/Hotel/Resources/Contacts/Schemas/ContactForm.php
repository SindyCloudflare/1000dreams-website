<?php

namespace App\Filament\Hotel\Resources\Contacts\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Direct Contact Channels')
                    ->columns(2)
                    ->schema([
                        TextInput::make('whatsapp_number')
                            ->label('WhatsApp Number')
                            ->placeholder('6281339748844')
                            ->helperText('Digits with country code, e.g. 6281339748844.')
                            ->required()
                            ->maxLength(50),
                        TextInput::make('phone')
                            ->tel()
                            ->maxLength(50),
                        TextInput::make('email')
                            ->email()
                            ->maxLength(255),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ]),
                Section::make('Location & Map Section')
                    ->columns(2)
                    ->schema([
                        TextInput::make('location_eyebrow')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('location_title')
                            ->required()
                            ->maxLength(255)
                            ->helperText('Supports simple inline <em> markup for italic emphasis.'),
                        TextInput::make('address')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('google_maps_url')
                            ->label('Google Maps Directions URL')
                            ->required()
                            ->rows(2)
                            ->columnSpanFull(),
                        Textarea::make('google_maps_embed_url')
                            ->label('Google Maps Embed URL')
                            ->required()
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
                Section::make('Contact Strip CTA')
                    ->columns(2)
                    ->schema([
                        TextInput::make('contact_eyebrow')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('contact_title')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('contact_cta_label')
                            ->label('CTA Button Label')
                            ->required()
                            ->maxLength(255),
                    ]),
            ]);
    }
}
