<?php

namespace App\Filament\Restaurant\Widgets;

use App\Filament\Restaurant\Resources\StorySlides\StorySlideResource;
use App\Models\Restaurant\StorySlide;
use Filament\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class StorySlidesOverviewWidget extends TableWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Galeri Slide Cerita')
            ->query(StorySlide::query()->ordered())
            ->defaultPaginationPageOption(5)
            ->columns([
                ImageColumn::make('image_preview')
                    ->label('Slide')
                    ->getStateUsing(fn (StorySlide $record): string => $record->resolvedImageUrl())
                    ->square(),
                TextColumn::make('caption')
                    ->label('Keterangan')
                    ->weight('semibold')
                    ->placeholder('—'),
                TextColumn::make('image_alt')
                    ->label('Teks Alt')
                    ->limit(45)
                    ->placeholder('—'),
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
                    ->url(fn (StorySlide $record): string => StorySlideResource::getUrl('edit', ['record' => $record])),
            ])
            ->headerActions([
                Action::make('manage')
                    ->label('Kelola Slide')
                    ->url(StorySlideResource::getUrl('index')),
            ]);
    }
}
