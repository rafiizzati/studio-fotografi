<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Integrasi API</title>
</head>
<body>
    <h1>Dashboard Integrasi Studio Fotografi</h1>

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <h2>Profil Pengguna</h2>
    <p>Nama: {{ $profile['name'] }}</p>
    <p>Email: {{ $profile['email'] }}</p>
    <p>Role: {{ $profile['role'] }}</p>

    <h2>Daftar Studio</h2>
    @foreach ($studios as $studio)
        <p>{{ $studio['name'] }} - {{ $studio['city'] }}</p>
    @endforeach

    <h2>Layanan Fotografi</h2>
    @foreach ($services as $service)
        <p>
            {{ $service['name'] }} -
            Rp{{ number_format($service['price'], 0, ',', '.') }}
        </p>
    @endforeach

    <h2>Peralatan</h2>
    @foreach ($equipment as $item)
        <p>
            {{ $item['name'] }} ({{ $item['brand'] }}) -
            Rp{{ number_format($item['rental_price_per_day'], 0, ',', '.') }}/hari
        </p>
    @endforeach

    <h2>Pemesanan Saya</h2>
    @forelse ($bookings as $booking)
        <p>
            {{ $booking['order_number'] }} -
            {{ $booking['status'] }} -
            Rp{{ number_format($booking['total_amount'], 0, ',', '.') }}
        </p>
    @empty
        <p>Belum ada pemesanan.</p>
    @endforelse

    <form method="POST" action="{{ route('api-bridge.logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>