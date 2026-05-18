@extends('layouts.app', ['title' => 'Dapur Resep - Home'])

@section('content')
    <section class="hero">
        <div class="hero-content">
            <h1>Kumpulan Resep Masakan Rumahan</h1>
            <p>Temukan inspirasi masakan sederhana untuk menu sehari-hari.</p>
        </div>
    </section>

    <main class="container">
        <h2 class="section-title">Resep Pilihan</h2>

        <div class="recipe-grid">
            @foreach ($recipes as $recipe)
                <article class="card">
                    <img
                        src="{{ asset('images/' . $recipe['image']) }}"
                        alt="{{ $recipe['title'] }}"
                        width="400"
                        height="250"
                    >

                    <div class="card-body">
                        <h3>{{ $recipe['title'] }}</h3>
                        <p>{{ $recipe['description'] }}</p>

                        <a href="{{ route('recipes.detail', $recipe['id']) }}" class="button">
                            Lihat Resep
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </main>
@endsection