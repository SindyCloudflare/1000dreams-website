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
            ->heading('Story Slider Gallery')
            ->query(StorySlide::query()->ordered())
            ->defaultPaginationPageOption(5)
            ->columns([
                ImageColumn::make('image_preview')
                    ->label('Slide')
                    ->getStateUsing(fn (StorySlide $record): string => $record->resolvedImageUrl())
                    ->square(),
                TextColumn::make('caption')
                    ->weight('semibold')
                    ->placeholder('—'),
                TextColumn::make('image_alt')
                    ->label('Alt Text')
                    ->limit(45)
                    ->placeholder('—'),
                TextColumn::make('sort_order')
                    ->label('Order')
                    ->numeric(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (StorySlide $record): string => StorySlideResource::getUrl('edit', ['record' => $record])),
            ])
            ->headerActions([
                Action::make('manage')
                    ->label('Manage Slides')
                    ->url(StorySlideResource::getUrl('index')),
            ]);
    }
}
