<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Tiket Wisata Cute</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&family=Pacifico&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(145deg, #ffe6ef, #ffd6ea, #fff0f7);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }

        .container {
            background: #fff;
            padding: 50px 70px;
            border-radius: 40px;
            box-shadow: 0 10px 30px rgba(255, 105, 180, 0.25);
            text-align: center;
            animation: bounceIn 1s ease;
            position: relative;
        }

        .container::before, .container::after {
            content: "💗";
            position: absolute;
            font-size: 60px;
            opacity: 0.2;
        }
        .container::before {
            top: -20px;
            left: -25px;
        }
        .container::after {
            bottom: -25px;
            right: -25px;
        }

        h1 {
            font-family: 'Pacifico', cursive;
            font-size: 45px;
            color: #ff69b4;
            margin-bottom: 10px;
        }

        p {
            color: #666;
            font-size: 18px;
            margin-bottom: 25px;
        }

        a {
            display: inline-block;
            margin: 10px;
            padding: 12px 25px;
            background: linear-gradient(90deg, #ffb6c1, #ff80ab);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 700;
            font-size: 16px;
            box-shadow: 0 5px 15px rgba(255, 105, 180, 0.3);
            transition: all 0.3s ease;
        }

        a:hover {
            background: linear-gradient(90deg, #ff80ab, #ff4081);
            transform: translateY(-4px);
        }

        .cute-icon {
            font-size: 60px;
            margin-bottom: 15px;
            animation: float 2s infinite ease-in-out;
        }

        footer {
            margin-top: 25px;
            font-size: 14px;
            color: #999;
        }

        @keyframes bounceIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="cute-icon">🧸</div>
        <h1>Hai Cantik! 💕</h1>
        <p>Yuk cari tahu harga tiket tempat wisata favoritmu 💖</p>
        <a href="/tiket/Papuma/20000">🎟 kawah wurung</a>
        <a href="/tiket/WatuUlo/15000">🌸 kawah ijen</a>
        <a href="/tiket/Bromo/30000">🌄 Bromo</a>
        <footer>© 2025 Cute Travel Portal 🩰</footer>
    </div>
</body>
</html>
