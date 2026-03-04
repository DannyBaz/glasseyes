{{-- resources/views/vendor/filament/components/panels/topbar.blade.php --}}

<nav {{ $attributes->class([
    'flex h-16 items-center gap-x-4 bg-white px-4 shadow-sm ring-1 ring-gray-950/5
     dark:bg-gray-900 dark:ring-white/10 md:px-6 lg:px-8'
]) }}>

    {{-- Sidebar toggle: open --}}
    <button class="fi-topbar-open-sidebar-btn lg:hidden"
            type="button"
            aria-label="Expand sidebar"
            x-on:click="$store.sidebar.open()">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
        </svg>
    </button>

    {{-- Sidebar toggle: close --}}
    <button class="fi-topbar-close-sidebar-btn lg:hidden"
            type="button"
            aria-label="Collapse sidebar"
            x-on:click="$store.sidebar.close()"
            x-show="$store.sidebar.isOpen"
            style="display:none">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M6 18 18 6M6 6l12 12"/>
        </svg>
    </button>

    <div x-persist="topbar.end.panel-admin" class="ms-auto flex items-center gap-x-4">

        {{-- Notification bell with badge --}}
        <x-filament-notifications::indicator />

        {{-- User dropdown --}}
        <div x-data="{ open: false }" class="fi-dropdown fi-user-menu">
            <div x-on:click="open = ! open" class="fi-dropdown-trigger flex cursor-pointer">
                <button aria-label="User menu" type="button" class="shrink-0">
                    <img class="fi-avatar rounded-full h-8 w-8 object-cover"
                         src="{{ auth()->user()->profile_photo_url
                                ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name ?? 'U') }}"
                         alt="Avatar">
                </button>
            </div>
        </div>

    </div>
</nav>
