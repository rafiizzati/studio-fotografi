<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peralatan Fotografi</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            color: #333;
        }

        .equipment-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .equipment {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        }

        .equipment h2 {
            margin-top: 0;
            color: #333;
        }

        .price {
            color: #167a45;
            font-size: 20px;
            font-weight: bold;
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
        <h1>Daftar Peralatan Fotografi</h1>

        @if ($error)
            <div class="error">
                {{ $error }}
            </div>
        @elseif (count($equipment) > 0)
            <div class="equipment-list">
                @foreach ($equipment as $item)
                    <div class="equipment">
                        <h2>{{ $item['name'] }}</h2>

                        <p>
                            <strong>Merek:</strong>
                            {{ $item['brand'] ?? '-' }}
                        </p>

                        <p>
                            <strong>Spesifikasi:</strong>
                            {{ $item['specification'] ?? '-' }}
                        </p>

                        <p class="price">
                            Rp {{ number_format($item['rental_price_per_day'], 0, ',', '.') }}
                            / hari
                        </p>

                        <p>
                            <strong>Stok:</strong>
                            {{ $item['stock'] }}
                        </p>

                        <p>
                            <strong>Kondisi:</strong>
                            {{ $item['condition'] }}
                        </p>

                        <p>
                            <strong>Studio ID:</strong>
                            {{ $item['studio_id'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <p>Belum ada peralatan fotografi.</p>
        @endif
    </div>
</body>
</html>
