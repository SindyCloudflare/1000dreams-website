<x-filament-widgets::widget>
    <x-filament::section
        heading="Ruang Kerja 1000 Dreams Hotel"
        description="Pintasan cepat untuk mengelola kamar, galeri Little Moments, dan melihat pratinjau situs hotel."
        icon="heroicon-o-globe-alt"
    >
        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;">
            <x-filament::button
                tag="a"
                :href="$homeUrl"
                target="_blank"
                rel="noopener noreferrer"
                color="gray"
                icon="heroicon-o-arrow-top-right-on-square"
            >
                Lihat Beranda Hotel
            </x-filament::button>

            <x-filament::button
                tag="a"
                :href="$roomsUrl"
                target="_blank"
                rel="noopener noreferrer"
                color="gray"
                icon="heroicon-o-home-modern"
            >
                Lihat Halaman Kamar
            </x-filament::button>

            <x-filament::button
                tag="a"
                :href="$createRoomUrl"
                color="primary"
                icon="heroicon-o-plus"
            >
                Tambah Kamar
            </x-filament::button>

            <x-filament::button
                tag="a"
                :href="$createGalleryUrl"
                color="info"
                outlined
                icon="heroicon-o-photo"
            >
                Tambah Momen
            </x-filament::button>

            <x-filament::button
                tag="a"
                :href="$contactUrl"
                color="warning"
                outlined
                icon="heroicon-o-phone"
            >
                Ubah Info Kontak
            </x-filament::button>
        </div>

        @if ($contact)
            <div style="margin-top: 1rem; padding-top: 0.75rem; border-top: 1px solid rgba(128, 128, 128, 0.2); display: flex; flex-wrap: wrap; gap: 0.5rem 1.5rem; font-size: 0.75rem; line-height: 1.25rem; opacity: 0.85;">
                @if (filled($contact->whatsapp_number))
                    <span><strong>WhatsApp:</strong> +{{ $contact->whatsapp_number }}</span>
                @endif
                @if (filled($contact->email))
                    <span><strong>Email:</strong> {{ $contact->email }}</span>
                @endif
                @if (filled($contact->address))
                    <span><strong>Alamat:</strong> {{ $contact->address }}</span>
                @endif
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
