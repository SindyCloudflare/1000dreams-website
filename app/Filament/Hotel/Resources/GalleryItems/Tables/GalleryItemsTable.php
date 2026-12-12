<?php

namespace App\Filament\Hotel\Resources\GalleryItems\Tables;

use App\Models\Hotel\GalleryItem;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class GalleryItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('image_preview')
                    ->label('Gambar')
                    ->getStateUsing(fn (GalleryItem $record): string => $record->resolvedImageUrl())
                    ->square(),
                TextColumn::make('eyebrow')
                    ->label('Eyebrow')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),
                ToggleColumn::make('is_featured')
                    ->label('Unggulan'),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable(),
                ToggleColumn::make('is_active')
                    ->label('Aktif'),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Aktif')
                    ->placeholder('Semua item')
                    ->trueLabel('Hanya aktif')
                    ->falseLabel('Hanya nonaktif'),
                TernaryFilter::make('is_featured')
                    ->label('Unggulan')
                    ->placeholder('Semua item')
                    ->trueLabel('Hanya unggulan')
                    ->falseLabel('Hanya standar'),
            ])
            ->emptyStateHeading('Belum ada item galeri')
            ->emptyStateDescription('Tambahkan foto untuk mengisi galeri Little Moments di situs hotel.')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
