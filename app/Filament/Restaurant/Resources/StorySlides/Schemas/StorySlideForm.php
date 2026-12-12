<?php

namespace App\Filament\Restaurant\Resources\StorySlides\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StorySlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Slide Image & Caption')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('image')
                            ->label('Upload Photo')
                            ->image()
                            ->disk('public')
                            ->directory('restaurant/story')
                            ->visibility('public')
                            ->columnSpanFull(),
                        TextInput::make('image_url')
                            ->label('Fallback Image URL')
                            ->url()
                            ->maxLength(500)
                            ->helperText('Used when no local photo is uploaded.'),
                        TextInput::make('image_alt')
                            ->label('Image Alt Text')
                            ->maxLength(255),
                        TextInput::make('caption')
                            ->label('Slide Caption')
                            ->placeholder('A warm welcome, served daily.')
                            ->maxLength(255)
                            ->columnSpanFull(),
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
