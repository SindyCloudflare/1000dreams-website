<?php

namespace App\Filament\Hotel\Resources\GalleryItems\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Little Moment Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('eyebrow')
                            ->placeholder('01 / COASTAL MOMENTS')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('title')
                            ->placeholder('Slow days by the sea')
                            ->required()
                            ->maxLength(255),
                    ]),
                Section::make('Media & Layout')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('image')
                            ->label('Upload Image')
                            ->image()
                            ->disk('public')
                            ->directory('hotel/gallery')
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
                        Toggle::make('is_featured')
                            ->label('Featured Large Card')
                            ->helperText('Spans two rows on desktop in the Little Moments grid.')
                            ->default(false),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ]),
            ]);
    }
}
