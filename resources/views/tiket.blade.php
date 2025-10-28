<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Wisata Imut</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&family=Pacifico&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(120deg, #ffd9ec, #ffeaf4, #fff0f8);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: #fff;
            border-radius: 30px;
            padding: 50px 60px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(255, 105, 180, 0.25);
            position: relative;
            animation: fadeIn 1s ease;
        }

        .card::before {
            content: "✨";
            font-size: 70px;
            position: absolute;
            top: -20px;
            left: 20px;
            opacity: 0.15;
        }

        h1 {
            font-family: 'Pacifico', cursive;
            font-size: 42px;
            color: #ff66b3;
            margin-bottom: 20px;
        }

        p {
            font-size: 18px;
            color: #555;
            margin: 10px 0;
        }

        .harga {
            font-size: 22px;
            color: #d81b60;
            background: #ffe4ec;
            padding: 10px 25px;
            border-radius: 25px;
            display: inline-block;
            margin-top: 15px;
            box-shadow: inset 0 2px 4px rgba(255, 105, 180, 0.2);
        }

        a {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 22px;
            background: linear-gradient(90deg, #ffb6c1, #ff80ab);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.25);
            transition: 0.3s;
        }

        a:hover {
            background: linear-gradient(90deg, #ff80ab, #ff4081);
            transform: translateY(-3px);
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>🎀 Tiket Wisata 🎀</h1>
        <p><strong>Tempat:</strong> {{ $tempat }}</p>
        <p class="harga">Harga Tiket: Rp {{ number_format($harga, 0, ',', '.') }}</p>
        <a href="/">⬅️ Kembali ke Halaman Utama</a>
    </div>
</body>
</html>
