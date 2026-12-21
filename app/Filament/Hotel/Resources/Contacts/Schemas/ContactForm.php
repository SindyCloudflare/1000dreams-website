<?php

namespace App\Filament\Hotel\Resources\Contacts\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make()
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        Section::make('Saluran Kontak Langsung')
                            ->description('Nomor telepon, WhatsApp, dan email utama untuk pertanyaan tamu.')
                            ->icon(Heroicon::OutlinedPhone)
                            ->columns(3)
                            ->schema([
                                TextInput::make('whatsapp_number')
                                    ->label('Nomor WhatsApp')
                                    ->prefixIcon(Heroicon::OutlinedChatBubbleOvalLeftEllipsis)
                                    ->placeholder('6281339748844')
                                    ->helperText('Angka dengan kode negara, mis. 6281339748844.')
                                    ->required()
                                    ->maxLength(50),
                                TextInput::make('phone')
                                    ->label('Telepon')
                                    ->prefixIcon(Heroicon::OutlinedPhone)
                                    ->tel()
                                    ->maxLength(50),
                                TextInput::make('email')
                                    ->label('Email')
                                    ->prefixIcon(Heroicon::OutlinedEnvelope)
                                    ->email()
                                    ->maxLength(255),
                            ]),
                        Section::make('Bagian Lokasi & Peta')
                            ->description('Alamat dan tautan Google Maps yang ditampilkan di bagian lokasi.')
                            ->icon(Heroicon::OutlinedMapPin)
                            ->columns(2)
                            ->schema([
                                TextInput::make('location_eyebrow')
                                    ->label('Eyebrow Lokasi')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('location_title')
                                    ->label('Judul Lokasi')
                                    ->required()
                                    ->maxLength(255)
                                    ->helperText('Mendukung tag <em> sederhana untuk teks miring.'),
                                TextInput::make('address')
                                    ->label('Alamat')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                Textarea::make('google_maps_url')
                                    ->label('URL Petunjuk Arah Google Maps')
                                    ->required()
                                    ->rows(2)
                                    ->columnSpanFull(),
                                Textarea::make('google_maps_embed_url')
                                    ->label('URL Sematan (Embed) Google Maps')
                                    ->required()
                                    ->rows(2)
                                    ->columnSpanFull(),
                            ]),
                        Section::make('CTA Strip Kontak')
                            ->description('Judul dan teks tombol untuk strip kontak di bagian bawah.')
                            ->icon(Heroicon::OutlinedMegaphone)
                            ->columns(3)
                            ->schema([
                                TextInput::make('contact_eyebrow')
                                    ->label('Eyebrow Kontak')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('contact_title')
                                    ->label('Judul Kontak')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('contact_cta_label')
                                    ->label('Label Tombol CTA')
                                    ->required()
                                    ->maxLength(255),
                            ]),
                    ]),
                Group::make()
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Visibilitas')
                            ->description('Atur apakah konfigurasi kontak ini aktif.')
                            ->icon(Heroicon::OutlinedEye)
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->helperText('Hanya pengaturan kontak aktif yang ditampilkan di situs.')
                                    ->default(true),
                            ]),
                    ]),
            ]);
    }
}
