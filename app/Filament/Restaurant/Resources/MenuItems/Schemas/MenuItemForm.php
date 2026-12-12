<?php

namespace App\Filament\Restaurant\Resources\MenuItems\Schemas;

use App\Support\WebpImageUpload;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class MenuItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make()
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        Section::make('Detail Hidangan')
                            ->description('Informasi utama hidangan dan harga bawaan yang ditampilkan di menu.')
                            ->icon(Heroicon::OutlinedClipboardDocumentList)
                            ->columns(2)
                            ->schema([
                                TextInput::make('category_label')
                                    ->label('Label Kategori / Indeks')
                                    ->placeholder('01 / SIGNATURE')
                                    ->maxLength(255),
                                TextInput::make('name')
                                    ->label('Nama Hidangan')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('description')
                                    ->label('Deskripsi')
                                    ->required()
                                    ->rows(4)
                                    ->columnSpanFull(),
                                TextInput::make('price_label')
                                    ->label('Label Harga Bawaan')
                                    ->default('Ask for today’s price')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                            ]),
                        Section::make('Varian Makanan')
                            ->description('Varian opsional (mis. ukuran, rasa, atau cara penyajian). Kosongkan jika tidak ada varian.')
                            ->icon(Heroicon::OutlinedSquares2x2)
                            ->schema([
                                Repeater::make('variants')
                                    ->label('Varian')
                                    ->relationship('variants')
                                    ->orderColumn('sort_order')
                                    ->defaultItems(0)
                                    ->addActionLabel('Tambah Varian Makanan')
                                    ->collapsible()
                                    ->cloneable()
                                    ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                                    ->columns(3)
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Nama Varian')
                                            ->placeholder('Whole Grilled / Large / Spicy')
                                            ->required()
                                            ->maxLength(255),
                                        TextInput::make('price_label')
                                            ->label('Label Harga Varian')
                                            ->placeholder('Kosongkan untuk pakai harga bawaan')
                                            ->maxLength(255),
                                        Toggle::make('is_active')
                                            ->label('Aktif')
                                            ->default(true)
                                            ->inline(false),
                                    ]),
                            ]),
                        Section::make('Foto Hidangan')
                            ->description('Unggah foto hidangan lokal atau masukkan URL gambar cadangan.')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->columns(2)
                            ->schema([
                                FileUpload::make('image')
                                    ->label('Unggah Foto Hidangan')
                                    ->image()
                                    ->imageEditor()
                                    ->maxSize(5120)
                                    ->disk('public')
                                    ->directory('restaurant/menu')
                                    ->visibility('public')
                                    ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => WebpImageUpload::store($file, 'restaurant/menu'))
                                    ->columnSpanFull(),
                                TextInput::make('image_url')
                                    ->label('URL Gambar Cadangan')
                                    ->prefixIcon(Heroicon::OutlinedLink)
                                    ->url()
                                    ->maxLength(500)
                                    ->helperText('Digunakan jika tidak ada foto lokal yang diunggah.'),
                                TextInput::make('image_alt')
                                    ->label('Teks Alt Gambar')
                                    ->placeholder('Jelaskan foto hidangan untuk aksesibilitas')
                                    ->maxLength(255),
                            ]),
                    ]),
                Group::make()
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Visibilitas & Urutan')
                            ->description('Atur apakah hidangan ini ditampilkan dan posisinya di menu.')
                            ->icon(Heroicon::OutlinedEye)
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->helperText('Hanya hidangan aktif yang ditampilkan di menu publik.')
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
