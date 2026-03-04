<x-filament::topbar.item>
    <x-filament::icon-button
        icon="heroicon-o-bell"
        label="Notifications"
        color="gray"
        tag="button"
        x-on:click="$dispatch('open-panel', { id: 'notifications' })"
    />
</x-filament::topbar.item>

