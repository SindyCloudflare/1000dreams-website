<x-filament-widgets::widget>
    <x-filament::section
        heading="1000 Dreams Restaurant Workspace"
        description="Quick shortcuts to manage story gallery slides, curate dishes & variants, and preview the live restaurant website."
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
                View Restaurant Site
            </x-filament::button>

            <x-filament::button
                tag="a"
                :href="$menuSectionUrl"
                target="_blank"
                rel="noopener noreferrer"
                color="gray"
                icon="heroicon-o-squares-2x2"
            >
                View Menu Section
            </x-filament::button>

            <x-filament::button
                tag="a"
                :href="$createMenuItemUrl"
                color="primary"
                icon="heroicon-o-plus"
            >
                Add Menu Item
            </x-filament::button>

            <x-filament::button
                tag="a"
                :href="$createStorySlideUrl"
                color="info"
                outlined
                icon="heroicon-o-photo"
            >
                Add Story Slide
            </x-filament::button>
        </div>

        <div style="margin-top: 1rem; padding-top: 0.75rem; border-top: 1px solid rgba(128, 128, 128, 0.2); display: flex; flex-wrap: wrap; gap: 0.5rem 1.5rem; font-size: 0.75rem; line-height: 1.25rem; opacity: 0.85;">
            <span><strong>Published Dishes:</strong> {{ $activeMenuItems }}</span>
            <span><strong>Active Variants:</strong> {{ $activeVariants }}</span>
            <span><strong>Active Story Slides:</strong> {{ $activeStorySlides }}</span>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
