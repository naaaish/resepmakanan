<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dapur Resep' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@500;600;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --bg: #fffaf3;
            --cream: #fff4e7;
            --cream-2: #fff8f0;
            --orange: #f2a86b;
            --orange-dark: #d98245;
            --orange-soft: #ffd9bd;
            --pink-soft: #ffe4df;
            --text: #4b3425;
            --muted: #8a6b55;
            --white: #ffffff;
            --shadow: rgba(168, 96, 43, 0.15);
            --border: #f3d8c2;
        }

        body {
            margin: 0;
            font-family: 'Nunito', Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .page-wrapper {
            width: 100%;
            min-height: 100vh;
            background: #fffdf9;
        }

        .navbar {
            width: 100%;
            height: 66px;
            background: #f7b77f;
            padding: 0 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: white;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-family: 'Pixelify Sans', cursive;
            font-size: 23px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .navbar span {
            font-size: 14px;
            font-weight: 800;
            padding: 7px 14px;
            color: #8a4c24;
            background: #fff1df;
            border-radius: 999px;
        }

        .hero {
            width: 100%;
            text-align: center;
            padding: 105px 24px 60px;
            background: #fffaf3;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: "+";
            position: absolute;
            top: 45px;
            left: 95px;
            color: #f2a86b;
            font-size: 20px;
            font-weight: 800;
        }

        .hero::after {
            content: "+";
            position: absolute;
            bottom: 35px;
            right: 115px;
            color: #f2a86b;
            font-size: 20px;
            font-weight: 800;
        }

        .hero h1 {
            margin: 0 0 18px;
            font-family: 'Pixelify Sans', cursive;
            font-size: 42px;
            line-height: 1.25;
            color: #dc8a4f;
            letter-spacing: 1.2px;
        }

        .hero h1 .highlight {
            display: inline-block;
            background: #ffd6c8;
            color: #c86f3d;
            padding: 4px 14px 8px;
            border-radius: 12px;
        }

        .hero p {
            max-width: 560px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.7;
        }

        .container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 42px 24px 86px;
        }

        .section-kicker {
            text-align: center;
            color: #c77b49;
            font-size: 13px;
            letter-spacing: 1.8px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .section-title {
            text-align: center;
            margin: 0 0 48px;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.5;
            font-weight: 700;
        }

        .recipe-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 42px;
        }

        .card {
            background: var(--white);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 16px 30px var(--shadow);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 22px 36px rgba(168, 96, 43, 0.2);
        }

        .card img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            display: block;
        }

        .card-body {
            padding: 26px 28px 30px;
        }

        .card-body h3 {
            margin: 0 0 14px;
            font-size: 18px;
            font-weight: 900;
            color: var(--text);
        }

        .card-body p {
            min-height: 72px;
            margin: 0 0 26px;
            color: var(--muted);
            line-height: 1.65;
            font-size: 15px;
        }

        .button {
            display: inline-block;
            padding: 11px 22px;
            background: #ffc7b8;
            color: #9b5a3a;
            text-decoration: none;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 800;
            border: none;
            transition: 0.2s ease;
        }

        .button:hover {
            background: var(--orange);
            color: white;
            transform: translateY(-1px);
        }

        .back-button {
            margin-bottom: 30px;
            background: #ffe2cf;
        }

        .detail-hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 70px;
            align-items: center;
            margin-bottom: 58px;
        }

        .detail-image-wrap {
            position: relative;
        }

        .detail-image-wrap::before {
            content: "+";
            position: absolute;
            top: -18px;
            left: -24px;
            color: #f2a86b;
            font-size: 22px;
            font-weight: 800;
        }

        .detail-image-wrap::after {
            content: "+";
            position: absolute;
            right: -18px;
            bottom: -20px;
            color: #f2a86b;
            font-size: 22px;
            font-weight: 800;
        }

        .detail-image {
            width: 100%;
            height: 410px;
            object-fit: cover;
            display: block;
            border-radius: 24px;
            border: 6px solid white;
            box-shadow: 0 18px 34px var(--shadow);
        }

        .detail-info h1 {
            margin: 18px 0 18px;
            font-family: 'Pixelify Sans', cursive;
            color: #dc8a4f;
            font-size: 42px;
            letter-spacing: 1px;
        }

        .detail-info p {
            color: var(--muted);
            line-height: 1.8;
            font-size: 15px;
            max-width: 460px;
        }

        .tags {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .tag {
            background: #ffe7dc;
            color: #b66c3e;
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
        }

        .info-boxes {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-top: 32px;
        }

        .mini-box {
            background: white;
            border-radius: 18px;
            box-shadow: 0 12px 24px var(--shadow);
            padding: 18px 12px;
            text-align: center;
            font-size: 13px;
            color: var(--muted);
            font-weight: 800;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 0.9fr 1.6fr;
            gap: 48px;
            align-items: start;
        }

        .content-box {
            border-radius: 28px;
            padding: 34px;
        }

        .ingredients-box {
            background: #ffe7d9;
        }

        .steps-box {
            background: #ffd0c6;
        }

        .content-box h2 {
            margin: 0 0 24px;
            font-family: 'Pixelify Sans', cursive;
            font-size: 26px;
            color: #b7673d;
        }

        .content-box ul,
        .content-box ol {
            margin: 0;
            padding-left: 0;
            list-style: none;
        }

        .content-box li {
            position: relative;
            padding-left: 34px;
            margin-bottom: 18px;
            color: #6f4b37;
            font-size: 15px;
            line-height: 1.55;
        }

        .content-box li::before {
            position: absolute;
            left: 0;
            top: 0;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: white;
            color: #d98245;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 900;
        }

        .ingredients-box li::before {
            content: "•";
        }

        .steps-box {
            counter-reset: step;
        }

        .steps-box li {
            counter-increment: step;
        }

        .steps-box li::before {
            content: counter(step);
        }

        .source-link {
            margin-top: 28px;
            color: var(--muted);
            font-size: 13px;
        }

        .source-link a {
            color: #c86f3d;
            font-weight: 800;
            text-decoration: none;
        }

        .footer {
            width: 100%;
            background: #f7b77f;
            color: white;
            text-align: center;
            padding: 34px 20px;
            font-size: 13px;
        }

        .footer p {
            margin: 5px 0;
        }

        .footer a {
            color: white;
            font-weight: 800;
        }

        @media (max-width: 900px) {
            .navbar {
                padding: 0 28px;
            }

            .recipe-grid,
            .detail-hero,
            .content-grid {
                grid-template-columns: 1fr;
            }

            .hero {
                padding: 75px 24px 50px;
            }

            .hero h1 {
                font-size: 34px;
            }

            .detail-info h1 {
                font-size: 34px;
            }

            .detail-image {
                height: 320px;
            }
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <nav class="navbar">
            <a href="{{ route('recipes.home') }}">Dapur Resep</a>
            <span>Laravel SSR</span>
        </nav>

        @yield('content')

        <footer class="footer">
            <p>© 2026 Dapur Resep</p>
            <p>
                Images by
                <a href="https://www.magnific.com/" target="_blank" rel="noopener">
                    Magnific / Freepik Company
                </a>
            </p>
        </footer>
    </div>
</body>
</html>