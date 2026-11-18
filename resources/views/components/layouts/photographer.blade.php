
@props(['title' => 'Fotografer'])

<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">

    <title>{{ $title }} | Studio Fotografi</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-zinc-950 text-zinc-100">

    @php
        $user = auth()->user();
    @endphp

    {{-- Header --}}
    <header class="border-b border-zinc-800 bg-zinc-900 shadow-lg">
        <div class="container mx-auto flex flex-wrap items-center justify-between gap-4 px-6 py-4">

            {{-- Logo --}}
            <a
                href="{{ route('photographer.dashboard') }}"
                class="text-xl font-bold text-amber-400 transition hover:text-amber-300"
            >
                Studio Fotografi
            </a>

            {{-- Navigasi --}}
            <nav class="flex flex-wrap items-center gap-2 sm:gap-4">

                {{-- Dashboard --}}
                <a
                    href="{{ route('photographer.dashboard') }}"
                    class="rounded-lg px-4 py-2 text-sm font-medium transition
                    {{ request()->routeIs('photographer.dashboard')
                        ? 'bg-amber-500/10 text-amber-400'
                        : 'text-zinc-300 hover:bg-zinc-800 hover:text-amber-400' }}"
                >
                    Dashboard
                </a>

                {{-- Rekening Bank --}}
                <a
                    href="{{ route('photographer.bank-accounts.index') }}"
                    class="rounded-lg px-4 py-2 text-sm font-medium transition
                    {{ request()->routeIs('photographer.bank-accounts.*')
                        ? 'bg-amber-500/10 text-amber-400'
                        : 'text-zinc-300 hover:bg-zinc-800 hover:text-amber-400' }}"
                >
                    Rekening Bank Saya
                </a>

                {{-- Logout --}}
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button
                        type="submit"
                        class="rounded-lg px-4 py-2 text-sm font-medium text-red-400 transition hover:bg-red-500/10 hover:text-red-300"
                    >
                        Logout
                    </button>
                </form>

            </nav>
        </div>
    </header>

    {{-- Konten Halaman --}}
    <main class="container mx-auto px-4 py-6 md:px-6 md:py-8">
        {{ $slot }}
    </main>

</body>
</html>
