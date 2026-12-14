<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Fotografi</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        h1 {
            color: #333;
        }

        .services {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .service {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        }

        .service h2 {
            margin-top: 0;
            color: #333;
        }

        .category {
            color: #666;
        }

        .price {
            font-size: 20px;
            font-weight: bold;
            color: #167a45;
        }

        .error {
            background: #ffe5e5;
            color: #b00020;
            padding: 15px;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Layanan Fotografi</h1>

        @if ($error)
            <div class="error">
                {{ $error }}
            </div>
        @elseif (count($services) > 0)
            <div class="services">
                @foreach ($services as $service)
                    <div class="service">
                        <h2>{{ $service['name'] }}</h2>

                        <p class="category">
                            Kategori: {{ $service['category'] ?? '-' }}
                        </p>

                        <p>
                            {{ $service['description'] ?? '-' }}
                        </p>

                        <p class="price">
                            Rp {{ number_format($service['price'], 0, ',', '.') }}
                        </p>

                        <p>
                            Durasi:
                            {{ $service['duration_hours'] ?? '-' }} jam
                        </p>

                        <p>
                            Studio ID:
                            {{ $service['studio_id'] ?? '-' }}
                        </p>

                        <p>
                            Status:
                            {{ $service['status'] ?? '-' }}
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <p>Belum ada layanan fotografi.</p>
        @endif
    </div>
</body>
</html>
