@props(['title' => 'Admin'])

@php
    $menu = [
        ['admin.dashboard',            'Dashboard',   'admin.dashboard'],
        ['admin.services',             'Layanan',     'admin.services'],
        ['admin.equipment',            'Peralatan',   'admin.equipment'],
        ['admin.photographers.index',  'Fotografer',  'admin.photographers.*'],
        ['admin.commissions.index',    'Komisi',      'admin.commissions.*'],
        ['admin.bank-accounts.index',  'Rekening',    'admin.bank-accounts.*'],
        ['admin.audit-logs.index',     'Audit log',   'admin.audit-logs.*'],
    ];
@endphp

<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">

    <title>{{ $title }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="min-h-screen bg-zinc-950 text-zinc-100">

    {{-- Header --}}
    <header class="border-b border-zinc-800 bg-zinc-900 shadow-lg">
        <div class="container mx-auto flex items-center justify-between px-6 py-4">

            <a
                href="{{ route('admin.dashboard') }}"
                class="text-xl font-bold text-amber-400 transition hover:text-amber-300"
            >
                Admin Studio
            </a>

            <div class="flex items-center gap-5">
                <a href="{{ route('home') }}" target="_blank"
                   class="text-sm font-medium text-zinc-400 transition hover:text-zinc-200">
                    Lihat situs
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button
                        type="submit"
                        class="text-sm font-medium text-red-400 transition hover:text-red-300"
                    >
                        Logout
                    </button>
                </form>
            </div>

        </div>

        {{-- Menu admin --}}
        <nav class="container mx-auto flex gap-1 overflow-x-auto px-4 pb-3 md:px-6" aria-label="Menu admin">
            @foreach ($menu as [$name, $label, $pattern])
                @php $active = request()->routeIs($pattern); @endphp
                <a href="{{ route($name) }}"
                   @if ($active) aria-current="page" @endif
                   class="whitespace-nowrap rounded-lg px-4 py-2 text-sm font-semibold transition {{ $active ? 'bg-amber-400/15 text-amber-300' : 'text-zinc-400 hover:bg-zinc-800 hover:text-zinc-100' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>
    </header>

    {{-- Konten Halaman --}}
    <main class="container mx-auto px-4 py-6 md:px-6 md:py-8">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>