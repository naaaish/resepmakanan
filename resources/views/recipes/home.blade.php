@extends('layouts.app', ['title' => 'Dapur Resep - Home'])

@section('content')
    <section class="hero">
        <h1 class="pixel-title">
            <span class="title-blue">Masak Jadi Lebih</span>
            <span class="title-pink">Ceria</span>
            <span class="title-blue">&</span>
            <span class="title-badge">Mudah</span>
        </h1>
        <p>
            Dapur Resep membantu kamu menemukan inspirasi dessert rumahan
            yang sederhana, manis, dan cocok untuk dibuat kapan saja.
        </p>
    </section>

    <main class="container">
        <div class="section-kicker">Resep Pilihan</div>
        <h2 class="section-title">
            Pilihan dessert sederhana<br>
            untuk dicoba di rumah.
        </h2>

        <div class="recipe-grid">
            @foreach ($recipes as $slug => $recipe)
                <article class="card">
                    <img
                        src="{{ $recipe['image_url'] }}"
                        alt="{{ $recipe['title'] }}"
                        width="400"
                        height="250"
                    >

                    <div class="card-body">
                        <h3>{{ $recipe['title'] }}</h3>
                        <p>{{ $recipe['description'] }}</p>

                        <a href="{{ route('recipes.detail', $slug) }}" class="button">
                            Lihat Resep
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </main>
@endsection