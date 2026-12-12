<?php

namespace App\Filament\Hotel\Resources\GalleryItems\Schemas;

use App\Support\WebpImageUpload;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class GalleryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make()
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        Section::make('Detail Little Moment')
                            ->description('Eyebrow dan judul yang ditampilkan pada kartu galeri Little Moments.')
                            ->icon(Heroicon::OutlinedSparkles)
                            ->columns(2)
                            ->schema([
                                TextInput::make('eyebrow')
                                    ->label('Eyebrow')
                                    ->placeholder('01 / COASTAL MOMENTS')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('title')
                                    ->label('Judul')
                                    ->placeholder('Slow days by the sea')
                                    ->required()
                                    ->maxLength(255),
                            ]),
                        Section::make('Foto Galeri')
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
                                    ->directory('hotel/gallery')
                                    ->visibility('public')
                                    ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => WebpImageUpload::store($file, 'hotel/gallery'))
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
                        Section::make('Visibilitas & Tata Letak')
                            ->description('Atur visibilitas kartu, ukuran unggulan, dan urutan tampil.')
                            ->icon(Heroicon::OutlinedEye)
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->default(true),
                                Toggle::make('is_featured')
                                    ->label('Kartu Besar Unggulan')
                                    ->helperText('Melebar dua baris di desktop pada grid Little Moments.')
                                    ->default(false),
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
