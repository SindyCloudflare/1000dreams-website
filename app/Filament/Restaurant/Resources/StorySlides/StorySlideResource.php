<?php

namespace App\Filament\Restaurant\Resources\StorySlides;

use App\Filament\Restaurant\Resources\StorySlides\Pages\CreateStorySlide;
use App\Filament\Restaurant\Resources\StorySlides\Pages\EditStorySlide;
use App\Filament\Restaurant\Resources\StorySlides\Pages\ListStorySlides;
use App\Filament\Restaurant\Resources\StorySlides\Schemas\StorySlideForm;
use App\Filament\Restaurant\Resources\StorySlides\Tables\StorySlidesTable;
use App\Models\Restaurant\StorySlide;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class StorySlideResource extends Resource
{
    protected static ?string $model = StorySlide::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Website Content';

    protected static ?string $navigationLabel = 'Story Slides';

    protected static ?string $modelLabel = 'Story Slide';

    protected static ?string $pluralModelLabel = 'Story Slides';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'caption';

    public static function form(Schema $schema): Schema
    {
        return StorySlideForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StorySlidesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStorySlides::route('/'),
            'create' => CreateStorySlide::route('/create'),
            'edit' => EditStorySlide::route('/{record}/edit'),
        ];
    }
}
