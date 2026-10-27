@props(['title' => 'Studio Fotografi'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-50 text-zinc-900">
    <header class="bg-white shadow p-4">
        <a href="{{ route('customer.home') }}" class="font-bold text-lg">Studio Fotografi</a>
    </header>
    <main class="container mx-auto p-4">
        {{ $slot }}
    </main>
</body>
</html>