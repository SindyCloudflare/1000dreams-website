<?php

namespace App\Filament\Hotel\Resources\Rooms\Schemas;

use App\Support\WebpImageUpload;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class RoomForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make()
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        Section::make('Detail Kamar')
                            ->description('Informasi utama dan tombol ajakan (CTA) yang ditampilkan di halaman kamar hotel.')
                            ->icon(Heroicon::OutlinedHomeModern)
                            ->columns(2)
                            ->schema([
                                TextInput::make('collection_label')
                                    ->label('Label Koleksi')
                                    ->placeholder('ROOM COLLECTION · 01')
                                    ->maxLength(255),
                                TextInput::make('name')
                                    ->label('Nama Kamar')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('description')
                                    ->label('Deskripsi')
                                    ->required()
                                    ->rows(4)
                                    ->columnSpanFull(),
                                TextInput::make('cta_label')
                                    ->label('Label Tombol CTA')
                                    ->default('Enquire about this room')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('cta_url')
                                    ->label('URL Tombol CTA Kustom')
                                    ->placeholder('Kosongkan untuk mengarah ke #contact di Beranda')
                                    ->prefixIcon(Heroicon::OutlinedLink)
                                    ->url()
                                    ->maxLength(255),
                            ]),
                        Section::make('Foto Kamar')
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
                                    ->directory('hotel/rooms')
                                    ->visibility('public')
                                    ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => WebpImageUpload::store($file, 'hotel/rooms'))
                                    ->columnSpanFull(),
                                TextInput::make('image_url')
                                    ->label('URL Gambar Cadangan')
                                    ->prefixIcon(Heroicon::OutlinedLink)
                                    ->url()
                                    ->maxLength(500)
                                    ->helperText('Digunakan jika tidak ada gambar lokal yang diunggah.'),
                                TextInput::make('image_alt')
                                    ->label('Teks Alt Gambar')
                                    ->placeholder('Jelaskan foto kamar untuk aksesibilitas')
                                    ->maxLength(255),
                            ]),
                    ]),
                Group::make()
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Visibilitas & Urutan')
                            ->description('Atur apakah kamar ini ditampilkan dan urutan tampilannya.')
                            ->icon(Heroicon::OutlinedEye)
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->helperText('Hanya kamar aktif yang ditampilkan di situs publik.')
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
