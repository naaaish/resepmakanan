@extends('layouts.app', ['title' => $recipe['title']])

@section('content')
    <main class="container">
        <a href="{{ route('recipes.home') }}" class="button back-button">
            ← Kembali ke Home
        </a>

        <section class="detail-hero">
            <div class="detail-image-wrap">
                <img
                    src="{{ $recipe['image_url'] }}"
                    alt="{{ $recipe['title'] }}"
                    class="detail-image"
                    width="600"
                    height="600"
                >
            </div>

            <div class="detail-info">
                <div class="tags">
                    <span class="tag">Dessert</span>
                    <span class="tag">Mudah Dibuat</span>
                </div>

                <h1>{{ $recipe['title'] }}</h1>
                <p>{{ $recipe['description'] }}</p>

                <div class="info-boxes">
                    <div class="mini-box">⏱<br>45 Menit</div>
                    <div class="mini-box">🍽<br>4 Porsi</div>
                    <div class="mini-box">♡<br>Mudah</div>
                </div>
            </div>
        </section>

        <section class="content-grid">
            <div class="content-box ingredients-box">
                <h2>Bahan-bahan</h2>
                <ul>
                    @foreach ($recipe['ingredients'] as $ingredient)
                        <li>{{ $ingredient }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="content-box steps-box">
                <h2>Langkah Membuat</h2>
                <ol>
                    @foreach ($recipe['steps'] as $step)
                        <li>{{ $step }}</li>
                    @endforeach
                </ol>

                <p class="source-link">
                    Sumber gambar:
                    <a href="{{ $recipe['source'] }}" target="_blank" rel="noopener">
                        Magnific
                    </a>
                </p>
            </div>
        </section>
    </main>
@endsection