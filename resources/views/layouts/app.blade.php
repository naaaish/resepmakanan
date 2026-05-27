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
            --blue: #a9c9ee;
            --blue-text: #7ea4d8;
            --pink: #ffc8d8;
            --pink-dark: #c7819c;
            --lavender: #dedbf5;
            --bg: #f3f8f9;
            --white: #ffffff;
            --text: #4a4a4a;
            --muted: #777777;
            --shadow: rgba(120, 120, 120, 0.18);
        }

        body {
            margin: 0;
            font-family: 'Nunito', Arial, sans-serif;
            background: #ffffff;
            color: var(--text);
        }

        .page-wrapper {
            width: 100%;
            min-height: 100vh;
            background: var(--bg);
        }

        .navbar {
            width: 100%;
            height: 70px;
            background: var(--blue);
            padding: 0 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 8px 22px rgba(120, 150, 190, 0.22);
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-family: 'Pixelify Sans', cursive;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .navbar span {
            display: none;
        }

        .hero {
            width: 100%;
            text-align: center;
            padding: 95px 24px 58px;
            background: var(--bg);
            position: relative;
        }

        .hero::before {
            content: "+";
            position: absolute;
            top: 42px;
            left: 72px;
            color: var(--pink);
            font-size: 20px;
            font-weight: 900;
        }

        .hero::after {
            content: "+";
            position: absolute;
            bottom: 32px;
            right: 88px;
            color: var(--pink);
            font-size: 20px;
            font-weight: 900;
        }

        .pixel-title {
            margin: 0 0 20px;
            font-family: 'Pixelify Sans', cursive;
            font-size: 38px;
            line-height: 1.35;
            letter-spacing: 1.4px;
            font-weight: 700;
        }

        .pixel-title span {
            margin-right: 5px;
        }

        .title-blue {
            color: #85a9dc;
        }

        .title-pink {
            color: #e6b3c3;
        }

        .title-badge {
            display: inline-block;
            background: #ffc8d8;
            color: #ffffff;
            padding: 7px 18px 10px;
            border-radius: 14px;
            margin-left: 8px;
            transform: rotate(-1.5deg);
            box-shadow: 0 10px 22px rgba(255, 200, 216, 0.45);
        }

        .hero p {
            max-width: 560px;
            margin: 0 auto;
            color: var(--text);
            font-size: 14px;
            line-height: 1.7;
        }

        .container {
            max-width: 1080px;
            margin: 0 auto;
            padding: 45px 24px 90px;
        }

        .section-kicker {
            text-align: center;
            color: var(--pink-dark);
            font-size: 13px;
            letter-spacing: 2px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .section-title {
            text-align: center;
            margin: 0 0 58px;
            color: var(--text);
            font-size: 14px;
            line-height: 1.5;
            font-weight: 700;
        }

        .recipe-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 42px;
        }

        .card {
            background: var(--white);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 18px 32px var(--shadow);
        }

        .card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }

        .card-body {
            padding: 28px 30px 34px;
        }

        .card-body h3 {
            margin: 0 0 15px;
            font-size: 16px;
            font-weight: 900;
            color: #3d3d3d;
        }

        .card-body p {
            min-height: 80px;
            margin: 0 0 30px;
            color: #666666;
            line-height: 1.65;
            font-size: 14px;
        }

        .button {
            display: inline-block;
            padding: 11px 24px;
            background: var(--pink);
            color: #9e6d80;
            text-decoration: none;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 800;
            border: none;
        }

        .back-button {
            margin-bottom: 32px;
            background: var(--pink);
            color: #9e6d80;
        }

        .detail-hero {
            display: grid;
            grid-template-columns: 0.9fr 1fr;
            gap: 82px;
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
            left: -18px;
            color: var(--pink);
            font-size: 20px;
            font-weight: 900;
        }

        .detail-image-wrap::after {
            content: "+";
            position: absolute;
            right: -16px;
            bottom: -20px;
            color: var(--lavender);
            font-size: 20px;
            font-weight: 900;
        }

        .detail-image {
            width: 100%;
            height: 370px;
            object-fit: cover;
            display: block;
            border-radius: 24px;
            border: 6px solid white;
            box-shadow: 0 18px 32px var(--shadow);
        }

        .detail-info h1 {
            margin: 18px 0 20px;
            font-family: 'Pixelify Sans', cursive;
            color: var(--blue-text);
            font-size: 34px;
            letter-spacing: 1px;
        }

        .detail-info p {
            color: var(--text);
            line-height: 1.75;
            font-size: 14px;
            max-width: 470px;
        }

        .tags {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .tag {
            background: var(--lavender);
            color: #8984b7;
            padding: 7px 15px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
        }

        .tag:first-child {
            background: #d7edf6;
            color: #7ca9bd;
        }

        .info-boxes {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 34px;
        }

        .mini-box {
            background: white;
            border-radius: 18px;
            box-shadow: 0 12px 25px rgba(120, 120, 120, 0.12);
            padding: 18px 12px;
            text-align: center;
            font-size: 12px;
            color: #555555;
            font-weight: 800;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 0.85fr 1.65fr;
            gap: 50px;
            align-items: start;
        }

        .content-box {
            border-radius: 28px;
            padding: 34px;
        }

        .ingredients-box {
            background: var(--lavender);
        }

        .steps-box {
            background: var(--pink);
        }

        .content-box h2 {
            margin: 0 0 26px;
            font-family: 'Pixelify Sans', cursive;
            font-size: 23px;
            color: #8a6d86;
        }

        .steps-box h2 {
            color: #9e6d80;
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
            color: #555555;
            font-size: 13px;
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
            color: #9e8ec5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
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
            color: #d08ba4;
        }

        .source-link {
            margin-top: 28px;
            color: #666666;
            font-size: 12px;
        }

        .source-link a {
            color: #9e6d80;
            font-weight: 800;
            text-decoration: none;
        }

        .footer {
            width: 100%;
            background: var(--blue);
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

            .detail-hero,
            .content-grid {
                grid-template-columns: 1fr;
            }

            .recipe-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 22px;
            }

            .card img {
                height: 170px;
            }

            .card-body {
                padding: 20px;
            }

            .card-body h3 {
                font-size: 14px;
            }

            .card-body p {
                font-size: 12px;
                min-height: 70px;
                margin-bottom: 22px;
            }

            .button {
                font-size: 12px;
                padding: 9px 16px;
            }

            .hero {
                padding: 75px 24px 50px;
            }

            .pixel-title {
                font-size: 32px;
            }

            .detail-info h1 {
                font-size: 32px;
            }

            .detail-image {
                height: 320px;
            }
        }

        @media (max-width: 650px) {
            .recipe-grid {
                grid-template-columns: 1fr;
            }

            .card img {
                height: 220px;
            }

            .card-body {
                padding: 28px 30px 34px;
            }

            .card-body h3 {
                font-size: 16px;
            }

            .card-body p {
                font-size: 14px;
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