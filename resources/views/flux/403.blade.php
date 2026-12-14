
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-zinc-100 dark:bg-zinc-900 p-6">
    <div class="w-full max-w-md rounded-xl bg-white dark:bg-zinc-800 p-8 shadow text-center">
        <h1 class="text-3xl font-bold text-red-600 mb-4">403</h1>

        <h2 class="text-xl font-semibold text-zinc-900 dark:text-white mb-3">
            Akses Ditolak
        </h2>

        <p class="text-zinc-600 dark:text-zinc-300 mb-6">
            Studio Anda sedang dinonaktifkan. Silakan hubungi Super Admin untuk informasi lebih lanjut.
        </p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                class="w-full rounded-lg bg-red-600 px-4 py-3 font-semibold text-white hover:bg-red-700">
                Keluar dari Akun
            </button>
        </form>
    </div>
</body>
</html>
