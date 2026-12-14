@props(['title' => 'Studio Fotografi'])

@php
    $platform = 'Studio Fotografi';

    $u = auth()->user();

    [$ctaHref, $ctaLabel] = match (true) {
        $u?->isSuperAdmin()   => [route('super.dashboard'), 'Dashboard'],
        $u?->isAdmin()        => [route('admin.dashboard'), 'Dashboard'],
        $u?->isPhotographer() => [route('photographer.dashboard'), 'Dashboard'],
        $u !== null           => [route('home'), 'Beranda'],
        default               => [null, null],
    };
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F5F4F0">
    <title>{{ $title }} | {{ $platform }}</title>

    <link rel="icon" href="/favicon.svg" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="public bg-paper font-body text-ink antialiased">

    {{-- Navbar --}}
    <header class="sticky top-0 z-50 border-b border-line bg-paper/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center gap-4 px-5 py-3">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <svg viewBox="0 0 32 32"
                     class="h-8 w-8 text-brass"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     aria-hidden="true">
                    <circle cx="16" cy="16" r="13"/>
                    <circle cx="16" cy="16" r="5"/>
                    <path d="M16 3l5 9M27.2 9.5L17.8 11M27.2 22.5l-7.4-6M16 29l-5-9M4.8 22.5l9.4-1.5M4.8 9.5l7.4 6"/>
                </svg>

                <span class="font-display text-lg font-semibold leading-none">
                    {{ $platform }}
                </span>
            </a>

            {{-- Tombol Menu Mobile --}}
            <button type="button"
                    data-nav-toggle
                    aria-controls="nav-menu"
                    aria-expanded="false"
                    aria-label="Buka menu"
                    class="ml-auto grid h-10 w-10 place-items-center rounded-full border border-line bg-white md:hidden">

                <svg viewBox="0 0 24 24"
                     class="h-5 w-5"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </button>

            {{-- Navigasi --}}
            <nav id="nav-menu"
                 class="absolute inset-x-0 top-full hidden flex-col gap-1 border-b border-line bg-paper px-5 pb-4 pt-2 text-sm font-semibold data-[open=true]:flex md:static md:ml-auto md:flex md:flex-row md:items-center md:gap-1 md:border-0 md:bg-transparent md:p-0">

                {{-- Beranda --}}
                <a href="{{ route('home') }}"
                   class="rounded-full px-4 py-2.5 text-mute transition hover:bg-brass-soft hover:text-brass-deep md:py-2">
                    Beranda
                </a>

                {{-- Daftarkan Studio --}}
                <a href="{{ url('/daftar-studio') }}"
                   class="rounded-full px-4 py-2.5 text-mute transition hover:bg-brass-soft hover:text-brass-deep md:py-2">
                    Daftarkan studio
                </a>

                {{-- Pengunjung --}}
                @if (!$u)

                    <a href="{{ route('login') }}"
                       class="mt-2 rounded-full bg-brass px-5 py-2.5 text-center font-semibold text-white transition hover:bg-brass-deep md:ml-2 md:mt-0">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                       class="mt-2 rounded-full border border-brass px-5 py-2.5 text-center font-semibold text-brass transition hover:bg-brass-soft md:ml-1 md:mt-0">
                        Daftar
                    </a>

                {{-- Pengguna yang Sudah Login --}}
                @else

                    <a href="{{ $ctaHref }}"
                       class="mt-2 rounded-full bg-brass px-5 py-2.5 text-center font-semibold text-white transition hover:bg-brass-deep md:ml-2 md:mt-0">
                        {{ $ctaLabel }}
                    </a>

                    {{-- Tombol Logout --}}
                    <form method="POST" action="{{ route('logout') }}" class="mt-2 md:ml-1 md:mt-0">
                        @csrf

                        <button type="submit"
                                class="w-full rounded-full border border-red-500 px-5 py-2.5 text-center font-semibold text-red-600 transition hover:bg-red-50">
                            Logout
                        </button>
                    </form>

                @endif

            </nav>
        </div>
    </header>

    {{-- Konten Halaman --}}
    <main>
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="mt-24 bg-ink text-white/80">
        <div class="mx-auto grid max-w-6xl gap-10 px-5 py-14 md:grid-cols-[1.4fr_1fr]">

            <div>
                <p class="font-display text-2xl font-semibold text-white">
                    {{ $platform }}
                </p>

                <p class="mt-3 max-w-xs text-sm leading-relaxed text-white/60">
                    Temukan studio foto yang pas dan sewa perlengkapan dalam satu tempat.
                </p>
            </div>

            <div>
                <p class="text-sm font-semibold text-white">
                    Jelajahi
                </p>

                <ul class="mt-3 space-y-2 text-sm">
                    <li>
                        <a href="{{ route('home') }}#studio"
                           class="transition hover:text-white">
                            Daftar studio
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('studio.register') }}"
                           class="transition hover:text-white">
                            Daftarkan studio
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10 px-5 py-5 text-center text-xs text-white/50">
            © {{ date('Y') }} {{ $platform }}. All rights reserved.
        </div>
    </footer>

</body>
</html>
