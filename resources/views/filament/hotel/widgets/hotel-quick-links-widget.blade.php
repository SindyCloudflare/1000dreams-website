<x-filament-widgets::widget>
    <x-filament::section
        heading="1000 Dreams Hotel Workspace"
        description="Quick shortcuts to publish rooms, curate Little Moments, and preview the live hotel website."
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
                View Hotel Home
            </x-filament::button>

            <x-filament::button
                tag="a"
                :href="$roomsUrl"
                target="_blank"
                rel="noopener noreferrer"
                color="gray"
                icon="heroicon-o-home-modern"
            >
                View Rooms Page
            </x-filament::button>

            <x-filament::button
                tag="a"
                :href="$createRoomUrl"
                color="primary"
                icon="heroicon-o-plus"
            >
                Add Room
            </x-filament::button>

            <x-filament::button
                tag="a"
                :href="$createGalleryUrl"
                color="info"
                outlined
                icon="heroicon-o-photo"
            >
                Add Moment
            </x-filament::button>

            <x-filament::button
                tag="a"
                :href="$contactUrl"
                color="warning"
                outlined
                icon="heroicon-o-phone"
            >
                Edit Contact Info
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
                    <span><strong>Address:</strong> {{ $contact->address }}</span>
                @endif
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
