<?php

namespace App\Filament\Hotel\Resources\RoomFacilities\Tables;

use App\Models\Hotel\RoomFacility;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class RoomFacilitiesTable
{
    public static function configure(Table $table, bool $includeRoomColumn = true): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns(array_values(array_filter([
                ImageColumn::make('image_preview')
                    ->label('Foto')
                    ->getStateUsing(fn (RoomFacility $record): string => $record->resolvedImageUrl())
                    ->square(),
                $includeRoomColumn
                    ? TextColumn::make('room.name')
                        ->label('Kamar')
                        ->badge()
                        ->searchable()
                        ->sortable()
                    : null,
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
                    ->label('Deskripsi')
                    ->limit(50)
                    ->toggleable(),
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
            ])))
            ->filters(array_values(array_filter([
                $includeRoomColumn
                    ? SelectFilter::make('room_id')
                        ->label('Kamar')
                        ->relationship('room', 'name')
                        ->searchable()
                        ->preload()
                    : null,
                TernaryFilter::make('is_active')
                    ->label('Status Aktif')
                    ->placeholder('Semua fasilitas')
                    ->trueLabel('Hanya aktif')
                    ->falseLabel('Hanya nonaktif'),
            ])))
            ->emptyStateHeading('Belum ada fasilitas kamar')
            ->emptyStateDescription('Tambahkan fasilitas dengan foto, judul, dan deskripsi singkat untuk kamar ini.')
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
