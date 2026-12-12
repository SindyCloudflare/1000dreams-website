<?php

namespace App\Filament\Restaurant\Resources\MenuItems\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MenuItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Dish Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('category_label')
                            ->label('Category / Index Label')
                            ->placeholder('01 / SIGNATURE')
                            ->maxLength(255),
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('price_label')
                            ->label('Default Price Label')
                            ->default('Ask for today’s price')
                            ->required()
                            ->maxLength(255),
                    ]),
                Section::make('Food Variants')
                    ->description('Optional variants (e.g. sizes, flavours, or preparation styles). Leave empty if the dish has no variants.')
                    ->schema([
                        Repeater::make('variants')
                            ->relationship('variants')
                            ->orderColumn('sort_order')
                            ->defaultItems(0)
                            ->addActionLabel('Add Food Variant')
                            ->columns(3)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Variant Name')
                                    ->placeholder('Whole Grilled / Large / Spicy')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('price_label')
                                    ->label('Variant Price Label')
                                    ->placeholder('Leave empty to use dish default')
                                    ->maxLength(255),
                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true)
                                    ->inline(false),
                            ]),
                    ]),
                Section::make('Media & Visibility')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('image')
                            ->label('Upload Dish Photo')
                            ->image()
                            ->disk('public')
                            ->directory('restaurant/menu')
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
