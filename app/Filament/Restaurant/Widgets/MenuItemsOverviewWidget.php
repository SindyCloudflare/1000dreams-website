<?php

namespace App\Filament\Restaurant\Widgets;

use App\Filament\Restaurant\Resources\MenuItems\MenuItemResource;
use App\Models\Restaurant\MenuItem;
use Filament\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class MenuItemsOverviewWidget extends TableWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('From Our Kitchen')
            ->query(MenuItem::query()->withCount('variants')->ordered())
            ->defaultPaginationPageOption(5)
            ->columns([
                ImageColumn::make('image_preview')
                    ->label('Foto')
                    ->getStateUsing(fn (MenuItem $record): string => $record->resolvedImageUrl())
                    ->square(),
                TextColumn::make('category_label')
                    ->label('Kategori')
                    ->placeholder('—'),
                TextColumn::make('name')
                    ->label('Nama')
                    ->weight('semibold'),
                TextColumn::make('price_label')
                    ->label('Harga')
                    ->placeholder('—'),
                TextColumn::make('variants_count')
                    ->label('Varian')
                    ->badge()
                    ->numeric(),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->numeric(),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label('Ubah')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (MenuItem $record): string => MenuItemResource::getUrl('edit', ['record' => $record])),
            ])
            ->headerActions([
                Action::make('manage')
                    ->label('Kelola Menu')
                    ->url(MenuItemResource::getUrl('index')),
            ]);
    }
}
