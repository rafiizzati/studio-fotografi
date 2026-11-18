
@props(['title' => 'Studio Fotografi'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#faf8f3] text-[#4b4035]">

    <!-- Navbar -->
    <header class="sticky top-0 z-50 border-b border-[#eee6d9] bg-white/95 shadow-sm backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">

            <a href="{{ route('customer.home') }}"
               class="text-xl font-bold tracking-wide text-[#a4864f] md:text-2xl">
                Studio Fotografi
            </a>

            <nav class="flex items-center gap-5">
                <a href="{{ route('customer.home') }}"
                   class="text-sm font-medium text-[#6f6253] transition hover:text-[#a4864f]">
                    Beranda
                </a>

                @auth
                    <span class="hidden text-sm text-[#817568] sm:inline">
                        Halo, {{ auth()->user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="rounded-full bg-[#a4864f] px-5 py-2 text-sm font-semibold text-white transition hover:bg-[#896b39]">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-full bg-[#a4864f] px-5 py-2 text-sm font-semibold text-white transition hover:bg-[#896b39]">
                        Login
                    </a>
                @endauth

            </nav>
        </div>
    </header>

    <!-- Konten Halaman -->
    <main class="mx-auto min-h-[70vh] max-w-7xl px-6 py-12 md:px-8 md:py-16">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-[#493d30] px-6 py-10 text-center text-[#e9dfd0]">
        <p class="text-xl font-bold text-[#d4b77e]">
            Studio Fotografi
        </p>

        <p class="mt-3 text-sm text-[#c9bba7]">
            Mengabadikan Momen, Menyimpan Kenangan.
        </p>

        <div class="mx-auto my-5 h-px max-w-xs bg-[#74634e]"></div>

        <p class="text-sm text-[#c9bba7]">
            © {{ date('Y') }} Studio Fotografi. All Rights Reserved.
        </p>
    </footer>

</body>
</html>
