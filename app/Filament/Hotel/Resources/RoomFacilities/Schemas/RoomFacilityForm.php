<?php

namespace App\Filament\Hotel\Resources\RoomFacilities\Schemas;

use App\Support\WebpImageUpload;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class RoomFacilityForm
{
    public static function configure(Schema $schema, bool $includeRoomSelect = true): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make()
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        Section::make('Detail Fasilitas')
                            ->description('Judul foto dan deskripsi singkat fasilitas kamar.')
                            ->icon(Heroicon::OutlinedSparkles)
                            ->schema(array_filter([
                                $includeRoomSelect
                                    ? Select::make('room_id')
                                        ->label('Kamar')
                                        ->relationship('room', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                    : null,
                                TextInput::make('title')
                                    ->label('Judul Fasilitas')
                                    ->placeholder('Private Garden Terrace')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('description')
                                    ->label('Deskripsi Singkat')
                                    ->placeholder('Jelaskan fasilitas ini secara singkat...')
                                    ->rows(3),
                            ])),
                        Section::make('Foto Fasilitas')
                            ->description('Unggah foto lokal atau masukkan URL gambar cadangan.')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->columns(2)
                            ->schema([
                                FileUpload::make('image')
                                    ->label('Unggah Foto')
                                    ->image()
                                    ->imageEditor()
                                    ->maxSize(5120)
                                    ->disk('public')
                                    ->directory('hotel/room-facilities')
                                    ->visibility('public')
                                    ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => WebpImageUpload::store($file, 'hotel/room-facilities'))
                                    ->columnSpanFull(),
                                TextInput::make('image_url')
                                    ->label('URL Gambar Cadangan')
                                    ->prefixIcon(Heroicon::OutlinedLink)
                                    ->url()
                                    ->maxLength(500)
                                    ->helperText('Digunakan jika tidak ada foto lokal yang diunggah.'),
                                TextInput::make('image_alt')
                                    ->label('Teks Alt Gambar')
                                    ->placeholder('Jelaskan foto untuk aksesibilitas')
                                    ->maxLength(255),
                            ]),
                    ]),
                Group::make()
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Visibilitas & Urutan')
                            ->description('Atur apakah fasilitas ini ditampilkan dan urutan tampilannya.')
                            ->icon(Heroicon::OutlinedEye)
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->helperText('Hanya fasilitas aktif yang ditampilkan di halaman kamar.')
                                    ->default(true),
                                TextInput::make('sort_order')
                                    ->label('Urutan Tampil')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0)
                                    ->required()
                                    ->helperText('Angka lebih kecil tampil lebih dulu.'),
                            ]),
                    ]),
            ]);
    }
}
