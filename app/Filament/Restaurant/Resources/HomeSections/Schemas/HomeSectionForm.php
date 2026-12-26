<?php

namespace App\Filament\Restaurant\Resources\HomeSections\Schemas;

use App\Enums\RestaurantHomeSection;
use App\Support\WebpImageUpload;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class HomeSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make()
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        Section::make('Bagian Halaman Utama Restoran')
                            ->description('Pilih bagian halaman utama restoran yang ingin dikelola gambarnya.')
                            ->icon(Heroicon::OutlinedSquares2x2)
                            ->schema([
                                Select::make('section')
                                    ->label('Bagian')
                                    ->options(array_combine(
                                        array_map(fn ($case) => $case->value, RestaurantHomeSection::cases()),
                                        array_map(fn ($case) => $case->label(), RestaurantHomeSection::cases()),
                                    ))
                                    ->required(),
                            ]),
                        Section::make('Gambar')
                            ->description('Unggah gambar lokal atau masukkan URL gambar cadangan.')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->columns(2)
                            ->schema([
                                FileUpload::make('image')
                                    ->label('Unggah Gambar')
                                    ->image()
                                    ->imageEditor()
                                    ->maxSize(5120)
                                    ->disk('public')
                                    ->directory('restaurant/home-sections')
                                    ->visibility('public')
                                    ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => WebpImageUpload::store($file, 'restaurant/home-sections'))
                                    ->columnSpanFull(),
                                TextInput::make('image_url')
                                    ->label('URL Gambar Cadangan')
                                    ->prefixIcon(Heroicon::OutlinedLink)
                                    ->url()
                                    ->maxLength(500)
                                    ->helperText('Digunakan jika tidak ada gambar lokal yang diunggah.'),
                                TextInput::make('image_alt')
                                    ->label('Teks Alt Gambar')
                                    ->placeholder('Jelaskan foto untuk aksesibilitas')
                                    ->maxLength(255),
                            ]),
                    ]),
                Group::make()
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Pengaturan')
                            ->description('Urutan tampil dan visibilitas bagian ini.')
                            ->icon(Heroicon::OutlinedEye)
                            ->schema([
                                TextInput::make('sort_order')
                                    ->label('Urutan Tampil')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0)
                                    ->required()
                                    ->helperText('Angka lebih kecil tampil lebih dulu.'),
                                Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->helperText('Hanya bagian aktif yang ditampilkan di situs.')
                                    ->default(true),
                            ]),
                    ]),
            ]);
    }
}
