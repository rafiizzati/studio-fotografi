<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Studio Fotografi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        h1 {
            color: #333;
        }

        .studio {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        }

        .studio h2 {
            margin-top: 0;
            color: #333;
        }

        .status {
            color: green;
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
        <h1>Daftar Studio Fotografi</h1>

        @if ($error)
            <div class="error">
                {{ $error }}
            </div>
        @elseif (count($studios) > 0)
            @foreach ($studios as $studio)
                <div class="studio">
                    <h2>{{ $studio['name'] }}</h2>

                    <p>
                        <strong>Kota:</strong>
                        {{ $studio['city'] ?? '-' }}
                    </p>

                    <p>
                        <strong>Deskripsi:</strong>
                        {{ $studio['description'] ?? '-' }}
                    </p>

                    <p>
                        <strong>Status:</strong>
                        <span class="status">
                            {{ $studio['status'] }}
                        </span>
                    </p>
                </div>
            @endforeach
        @else
            <p>Belum ada data studio.</p>
        @endif
    </div>
</body>
</html>
