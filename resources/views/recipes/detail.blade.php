@extends('layouts.app', ['title' => $recipe['title']])

@section('content')
    <main class="container">
        <a href="{{ route('recipes.home') }}" class="button">
            ← Kembali ke Home
        </a>

        <div style="height: 24px;"></div>

        <article class="detail-card">
            <img
                src="{{ asset('images/' . $recipe['image']) }}"
                alt="{{ $recipe['title'] }}"
                width="900"
                height="450"
            >

            <div class="detail-content">
                <h1>{{ $recipe['title'] }}</h1>
                <p>{{ $recipe['description'] }}</p>

                <div class="content-grid">
                    <section class="content-box">
                        <h2>Bahan-bahan</h2>
                        <ul>
                            @foreach ($recipe['ingredients'] as $ingredient)
                                <li>{{ $ingredient }}</li>
                            @endforeach
                        </ul>
                    </section>

                    <section class="content-box">
                        <h2>Langkah Memasak</h2>
                        <ol>
                            @foreach ($recipe['steps'] as $step)
                                <li>{{ $step }}</li>
                            @endforeach
                        </ol>
                    </section>
                </div>

                <p class="source-link">
                    Sumber gambar:
                    <a href="{{ $recipe['source'] }}" target="_blank" rel="noopener">
                        Magnific
                    </a>
                </p>
            </div>
        </article>
    </main>
@endsection