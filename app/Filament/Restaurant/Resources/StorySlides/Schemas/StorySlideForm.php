<?php

namespace App\Filament\Restaurant\Resources\StorySlides\Schemas;

use App\Support\WebpImageUpload;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class StorySlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make()
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        Section::make('Gambar & Keterangan Slide')
                            ->description('Unggah foto cerita dan atur keterangan opsionalnya.')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->columns(2)
                            ->schema([
                                FileUpload::make('image')
                                    ->label('Unggah Foto')
                                    ->image()
                                    ->imageEditor()
                                    ->maxSize(5120)
                                    ->disk('public')
                                    ->directory('restaurant/story')
                                    ->visibility('public')
                                    ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => WebpImageUpload::store($file, 'restaurant/story'))
                                    ->columnSpanFull(),
                                TextInput::make('image_url')
                                    ->label('URL Gambar Cadangan')
                                    ->prefixIcon(Heroicon::OutlinedLink)
                                    ->url()
                                    ->maxLength(500)
                                    ->helperText('Digunakan jika tidak ada foto lokal yang diunggah.'),
                                TextInput::make('image_alt')
                                    ->label('Teks Alt Gambar')
                                    ->placeholder('Jelaskan foto slide untuk aksesibilitas')
                                    ->maxLength(255),
                                TextInput::make('caption')
                                    ->label('Keterangan Slide')
                                    ->placeholder('A warm welcome, served daily.')
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                            ]),
                    ]),
                Group::make()
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Visibilitas & Urutan')
                            ->description('Atur apakah slide ini ditampilkan dan urutannya.')
                            ->icon(Heroicon::OutlinedEye)
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->helperText('Hanya slide aktif yang muncul di karosel cerita.')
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
