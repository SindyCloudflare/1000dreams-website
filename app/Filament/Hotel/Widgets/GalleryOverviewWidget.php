<?php

namespace App\Filament\Hotel\Widgets;

use App\Filament\Hotel\Resources\GalleryItems\GalleryItemResource;
use App\Models\Hotel\GalleryItem;
use Filament\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class GalleryOverviewWidget extends TableWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Galeri Little Moments')
            ->query(GalleryItem::query()->ordered())
            ->defaultPaginationPageOption(5)
            ->columns([
                ImageColumn::make('image_preview')
                    ->label('Gambar')
                    ->getStateUsing(fn (GalleryItem $record): string => $record->resolvedImageUrl())
                    ->square(),
                TextColumn::make('eyebrow')
                    ->label('Eyebrow')
                    ->placeholder('—'),
                TextColumn::make('title')
                    ->label('Judul')
                    ->weight('semibold'),
                IconColumn::make('is_featured')
                    ->label('Unggulan')
                    ->boolean(),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->numeric(),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label('Ubah')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (GalleryItem $record): string => GalleryItemResource::getUrl('edit', ['record' => $record])),
            ])
            ->headerActions([
                Action::make('manage')
                    ->label('Kelola Galeri')
                    ->url(GalleryItemResource::getUrl('index')),
            ]);
    }
}
