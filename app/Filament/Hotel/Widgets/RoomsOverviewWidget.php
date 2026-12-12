<?php

namespace App\Filament\Hotel\Widgets;

use App\Filament\Hotel\Resources\Rooms\RoomResource;
use App\Models\Hotel\Room;
use Filament\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RoomsOverviewWidget extends TableWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Room Collection')
            ->query(Room::query()->ordered())
            ->defaultPaginationPageOption(5)
            ->columns([
                ImageColumn::make('image_preview')
                    ->label('Image')
                    ->getStateUsing(fn (Room $record): string => $record->resolvedImageUrl())
                    ->square(),
                TextColumn::make('collection_label')
                    ->label('Collection')
                    ->placeholder('—'),
                TextColumn::make('name')
                    ->weight('semibold'),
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
                    ->url(fn (Room $record): string => RoomResource::getUrl('edit', ['record' => $record])),
            ])
            ->headerActions([
                Action::make('manage')
                    ->label('Manage Rooms')
                    ->url(RoomResource::getUrl('index')),
            ]);
    }
}
