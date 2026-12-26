<?php

namespace App\Filament\Hotel\Resources\HomeSections\Tables;

use App\Enums\HotelHomeSection;
use App\Models\Hotel\HomeSection as HomeSectionModel;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class HomeSectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('image_preview')
                    ->label('Gambar')
                    ->getStateUsing(fn (HomeSectionModel $record): string => $record->resolvedImageUrl())
                    ->square(),
                TextColumn::make('section')
                    ->label('Bagian')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => match ($state) {
                        HotelHomeSection::Hero => 'Hero',
                        HotelHomeSection::Experiences => 'Experiences',
                        HotelHomeSection::Story => 'Story',
                        HotelHomeSection::Features => 'Features',
                        HotelHomeSection::Offer => 'Offer',
                        default => (string) $state,
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('image_alt')
                    ->label('Teks Alt Gambar')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),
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
                    ->placeholder('Semua bagian')
                    ->trueLabel('Hanya aktif')
                    ->falseLabel('Hanya nonaktif'),
            ])
            ->emptyStateHeading('Belum ada bagian halaman utama')
            ->emptyStateDescription('Tambahkan bagian untuk mengisi konten halaman utama hotel.')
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
