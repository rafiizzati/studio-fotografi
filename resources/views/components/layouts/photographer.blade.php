@props(['title' => 'Fotografer'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-50 text-zinc-900">
    <header class="bg-white shadow p-4 flex justify-between items-center">
        <a href="{{ route('photographer.dashboard') }}" class="font-bold">Portal Fotografer</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="text-red-600 text-sm">Logout</button>
        </form>
    </header>
    <main class="container mx-auto p-4">
        {{ $slot }}
    </main>
</body>
</html>