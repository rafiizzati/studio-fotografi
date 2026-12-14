
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">
    @php
        $user = auth()->user();

        $dashboardRoute = $user?->isSuperAdmin()
            ? route('super.dashboard')
            : ($user?->isAdmin()
                ? route('admin.dashboard')
                : ($user?->isPhotographer()
                    ? route('photographer.dashboard')
                    : route('dashboard')));

        // Admin dan fotografer melihat nama studionya di sidebar.
        $sidebarHeading = ($user?->isAdmin() || $user?->isPhotographer())
            ? ($user->studio?->name ?? __('Platform'))
            : __('Platform');

        // Menghitung pengajuan studio yang masih menunggu persetujuan.
        $pendingApplications = $user?->isSuperAdmin()
            ? \App\Models\StudioApplication::where('status', 'pending')->count()
            : 0;
    @endphp

    <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">

        <flux:sidebar.header>
            <x-app-logo
                :sidebar="true"
                :href="$dashboardRoute"
                wire:navigate />

            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            <flux:sidebar.group :heading="$sidebarHeading" class="grid">

                {{-- Menu Dashboard --}}
                <flux:sidebar.item
                    icon="home"
                    :href="$dashboardRoute"
                    :current="request()->routeIs('super.dashboard', 'admin.dashboard', 'photographer.dashboard', 'dashboard')"
                    wire:navigate>
                    {{ __('Dashboard') }}
                </flux:sidebar.item>

                {{-- Menu Khusus Super Admin --}}
                @if ($user?->isSuperAdmin())

                    <flux:sidebar.item
                        icon="building-storefront"
                        :href="route('super.studios.index')"
                        :current="request()->routeIs('super.studios.*')"
                        wire:navigate>
                        Kelola Studio
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="inbox-arrow-down"
                        :href="route('super.applications.index')"
                        :current="request()->routeIs('super.applications.*')"
                        :badge="$pendingApplications ?: null"
                        wire:navigate>
                        Pengajuan Studio
                    </flux:sidebar.item>

                @endif

                {{-- Menu Khusus Admin --}}
                @if ($user?->isAdmin())

                    <flux:sidebar.item
                        icon="camera"
                        :href="route('admin.services')"
                        :current="request()->routeIs('admin.services')"
                        wire:navigate>
                        Manajemen Layanan
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="wrench-screwdriver"
                        :href="route('admin.equipment')"
                        :current="request()->routeIs('admin.equipment')"
                        wire:navigate>
                        Manajemen Peralatan
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="clipboard-document-list"
                        :href="route('admin.orders.index')"
                        :current="request()->routeIs('admin.orders.*')"
                        wire:navigate>
                        Manajemen Pesanan
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="building-storefront"
                        :href="route('admin.studio.edit')"
                        :current="request()->routeIs('admin.studio.*')"
                        wire:navigate>
                        Profil Studio
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="users"
                        :href="route('admin.photographers.index')"
                        :current="request()->routeIs('admin.photographers.*')"
                        wire:navigate>
                        Manajemen Fotografer
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="wallet"
                        :href="route('admin.commissions.index')"
                        :current="request()->routeIs('admin.commissions.*')"
                        wire:navigate>
                        Manajemen Komisi
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        :href="route('admin.bank-accounts.index')"
                        :current="request()->routeIs('admin.bank-accounts.*')"
                        wire:navigate>
                        Manajemen Rekening Bank
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        :href="route('admin.audit-logs.index')"
                        :current="request()->routeIs('admin.audit-logs.*')"
                        wire:navigate>
                        Riwayat Audit Log
                    </flux:sidebar.item>

                @endif

                {{-- Menu Khusus Fotografer --}}
                @if ($user?->isPhotographer())

                    <flux:sidebar.item
                        icon="wallet"
                        :href="route('photographer.bank-accounts.index')"
                        :current="request()->routeIs('photographer.bank-accounts.*')"
                        wire:navigate>
                        Rekening Bank Saya
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="calendar"
                        :href="route('photographer.schedules.index')"
                        :current="request()->routeIs('photographer.schedules.*')"
                        wire:navigate>
                        Jadwal Saya
                    </flux:sidebar.item>

                @endif

            </flux:sidebar.group>
        </flux:sidebar.nav>

        <flux:spacer />

        <flux:sidebar.nav>
            <flux:sidebar.item
                icon="folder-git-2"
                href="https://github.com/laravel/livewire-starter-kit"
                target="_blank">
                {{ __('Repository') }}
            </flux:sidebar.item>

            <flux:sidebar.item
                icon="book-open-text"
                href="https://laravel.com/docs/starter-kits#livewire"
                target="_blank">
                {{ __('Documentation') }}
            </flux:sidebar.item>
        </flux:sidebar.nav>

        {{-- Tombol Logout Desktop --}}
        <div class="border-t border-zinc-200 p-3 dark:border-zinc-700">
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf

                <flux:button
                    type="submit"
                    variant="ghost"
                    icon="arrow-right-start-on-rectangle"
                    class="w-full justify-start">
                    Keluar
                </flux:button>
            </form>
        </div>

    </flux:sidebar>

    {{-- Mobile User Menu --}}
    <flux:header class="lg:hidden">
        <flux:sidebar.toggle
            class="lg:hidden"
            icon="bars-2"
            inset="left" />

        <flux:spacer />

        <flux:dropdown position="top" align="end">
            <flux:profile
                :initials="$user->initials()"
                icon-trailing="chevron-down" />

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <flux:avatar
                                :name="$user->name"
                                :initials="$user->initials()" />

                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <flux:heading class="truncate">
                                    {{ $user->name }}
                                </flux:heading>

                                <flux:text class="truncate">
                                    {{ $user->email }}
                                </flux:text>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item
                        :href="route('profile.edit')"
                        icon="cog"
                        wire:navigate>
                        {{ __('Settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf

                    <flux:menu.item
                        as="button"
                        type="submit"
                        icon="arrow-right-start-on-rectangle"
                        class="w-full cursor-pointer"
                        data-test="logout-button">
                        {{ __('Log out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{ $slot }}

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>

</html>
