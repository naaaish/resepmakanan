<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dapur Resep' }}</title>

    <!-- Font biasa -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Pixel buat judul, sans buat isi -->
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400;600;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --bg: #fffaf5;
            --surface: #fff4ea;
            --surface-2: #ffffff;
            --primary: #e58e52;
            --primary-dark: #cc7340;
            --primary-soft: #f7d7bd;
            --text: #4b3425;
            --text-soft: #7a5a45;
            --accent: #f2b880;
            --shadow: rgba(183, 114, 62, 0.12);
            --border: #f0d8c4;
        }

        body {
            margin: 0;
            font-family: 'Nunito', Arial, Helvetica, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .navbar {
            background: #fff3e8;
            border-bottom: 2px solid var(--border);
            padding: 18px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .navbar a {
            color: var(--primary-dark);
            text-decoration: none;
            font-weight: 800;
            font-size: 22px;
            letter-spacing: 0.3px;
        }

        .navbar span {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-soft);
            background: #ffe6d0;
            padding: 8px 14px;
            border-radius: 999px;
        }

        .hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #f7c89f, #eaa56f);
            color: white;
            padding: 85px 60px;
            text-align: center;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0.18;
            background-image:
                linear-gradient(90deg, rgba(255,255,255,0.7) 1px, transparent 1px),
                linear-gradient(rgba(255,255,255,0.7) 1px, transparent 1px);
            background-size: 22px 22px;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            margin: 0 0 16px;
            font-family: 'Pixelify Sans', cursive;
            font-size: 64px;
            line-height: 1.1;
            color: #fffdfb;
            text-shadow: 3px 3px 0 rgba(140, 76, 34, 0.22);
        }

        .hero p {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #fff8f2;
        }

        .container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 42px 24px;
        }

        .section-title {
            margin-bottom: 24px;
            font-size: 36px;
            font-family: 'Pixelify Sans', cursive;
            color: var(--primary-dark);
            letter-spacing: 0.5px;
        }

        .recipe-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 26px;
        }

        .card {
            background: var(--surface-2);
            border: 2px solid var(--border);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 12px 28px var(--shadow);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 34px rgba(183, 114, 62, 0.18);
        }

        .card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            display: block;
        }

        .card-body {
            padding: 22px;
        }

        .card-body h3 {
            margin: 0 0 10px;
            font-size: 32px;
            line-height: 1.15;
            font-family: 'Pixelify Sans', cursive;
            color: var(--text);
        }

        .card-body p {
            margin: 0 0 18px;
            line-height: 1.7;
            font-size: 18px;
            color: var(--text-soft);
        }

        .button {
            display: inline-block;
            padding: 12px 18px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 14px;
            font-weight: 800;
            border: none;
            box-shadow: 0 6px 14px rgba(229, 142, 82, 0.25);
            transition: 0.2s ease;
        }

        .button:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .detail-card {
            background: var(--surface-2);
            border: 2px solid var(--border);
            border-radius: 24px;
            box-shadow: 0 12px 28px var(--shadow);
            overflow: hidden;
        }

        .detail-card img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            display: block;
        }

        .detail-content {
            padding: 34px;
        }

        .detail-content h1 {
            margin-top: 0;
            margin-bottom: 14px;
            font-size: 46px;
            line-height: 1.15;
            font-family: 'Pixelify Sans', cursive;
            color: var(--primary-dark);
        }

        .detail-content p {
            line-height: 1.8;
            font-size: 18px;
            color: var(--text-soft);
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            margin-top: 28px;
        }

        .content-box {
            background: var(--surface);
            border: 2px dashed #efc7a6;
            border-radius: 18px;
            padding: 24px;
        }

        .content-box h2 {
            margin-top: 0;
            margin-bottom: 16px;
            font-size: 28px;
            font-family: 'Pixelify Sans', cursive;
            color: var(--primary-dark);
        }

        .content-box li {
            margin-bottom: 10px;
            line-height: 1.6;
            color: var(--text);
            font-size: 17px;
        }

        .source-link {
            margin-top: 22px;
            font-size: 14px;
            color: var(--text-soft);
        }

        .source-link a {
            color: var(--primary-dark);
            text-decoration: none;
            font-weight: 800;
        }

        .footer {
            text-align: center;
            padding: 30px 20px;
            color: var(--text-soft);
            font-size: 14px;
            background: #fff3e8;
            border-top: 2px solid var(--border);
            margin-top: 30px;
        }

        .footer a {
            color: var(--primary-dark);
            font-weight: 800;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 16px 20px;
            }

            .navbar a {
                font-size: 20px;
            }

            .navbar span {
                font-size: 13px;
                padding: 6px 12px;
            }

            .hero {
                padding: 60px 24px;
            }

            .hero h1 {
                font-size: 42px;
            }

            .hero p {
                font-size: 18px;
            }

            .section-title {
                font-size: 30px;
            }

            .card-body h3 {
                font-size: 28px;
            }

            .detail-content h1 {
                font-size: 34px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .detail-card img {
                height: 260px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('recipes.home') }}">Dapur Resep</a>
        <span>Laravel SSR</span>
    </nav>

    @yield('content')

    <footer class="footer">
        <p>Website resep masakan untuk pengujian performa SSR menggunakan Laravel.</p>
        <p>
            Images by
            <a href="https://www.magnific.com/" target="_blank" rel="noopener">
                Magnific / Freepik Company
            </a>.
        </p>
    </footer>
</body>
</html>