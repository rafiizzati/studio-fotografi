
@props(['title' => 'Admin'])

<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">

    <title>{{ $title }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-zinc-950 text-zinc-100">

    {{-- Header --}}
    <header class="bg-zinc-900 border-b border-zinc-800 shadow-lg">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">

            {{-- Logo / Nama Studio --}}
            <a
                href="{{ route('admin.dashboard') }}"
                class="font-bold text-xl text-amber-400 hover:text-amber-300 transition"
            >
                Admin Studio
            </a>

            {{-- Tombol Logout --}}
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="text-red-400 hover:text-red-300 text-sm font-medium transition"
                >
                    Logout
                </button>
            </form>

        </div>
    </header>

    {{-- Konten Halaman --}}
    <main class="container mx-auto px-4 py-6 md:px-6 md:py-8">
        {{ $slot }}
    </main>

</body>
</html>
