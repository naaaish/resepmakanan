<?php

namespace App\Http\Controllers;

class RecipeController extends Controller
{
    private array $recipes = [
        'nasigoreng' => [
            'id' => 'nasigoreng',
            'title' => 'Nasi Goreng Spesial',
            'image' => 'nasi-goreng.jpg',
            'source' => 'https://www.magnific.com/free-photo/basil-minced-pork-with-rice-fried-egg_10726305.htm#fromView=search&page=1&position=3&uuid=2d54afb8-72bb-4cd3-b676-c86503400e73&query=nasi+goreng',
            'description' => 'Nasi goreng sederhana dengan bumbu bawang, kecap, dan telur.',
            'ingredients' => [
                '1 piring nasi putih',
                '1 butir telur',
                '2 siung bawang putih',
                '3 siung bawang merah',
                '2 sdm kecap manis',
                'Garam dan merica secukupnya',
            ],
            'steps' => [
                'Haluskan bawang merah dan bawang putih.',
                'Tumis bumbu hingga harum.',
                'Masukkan telur, lalu orak-arik.',
                'Masukkan nasi dan aduk rata.',
                'Tambahkan kecap, garam, dan merica.',
                'Masak hingga matang dan sajikan.',
            ],
        ],
        'sotoayam' => [
            'id' => 'sotoayam',
            'title' => 'Soto Ayam Kuah Kuning',
            'image' => 'soto-ayam.jpg',
            'source' => 'https://www.magnific.com/free-photo/close-up-high-protein-soup-meal_18407373.htm#fromView=search&page=1&position=0&uuid=8d47b5f8-d7d9-4b61-a450-7f81a79aab55&query=soto',
            'description' => 'Soto ayam hangat dengan kuah kuning dan pelengkap sederhana.',
            'ingredients' => [
                '250 gram ayam',
                '1 liter air',
                '2 siung bawang putih',
                '3 siung bawang merah',
                '1 ruas kunyit',
                'Daun bawang secukupnya',
                'Garam secukupnya',
            ],
            'steps' => [
                'Rebus ayam hingga matang.',
                'Haluskan bawang dan kunyit.',
                'Tumis bumbu hingga harum.',
                'Masukkan bumbu ke dalam air rebusan ayam.',
                'Tambahkan garam dan daun bawang.',
                'Sajikan dengan nasi atau lontong.',
            ],
        ],
        'miegoreng' => [
            'id' => 'miegoreng',
            'title' => 'Mie Goreng Rumahan',
            'image' => 'mie-goreng.jpg',
            'source' => 'https://www.magnific.com/free-photo/flat-lay-tasty-composition-noodles-table_11741216.htm#fromView=search&page=1&position=4&uuid=94550625-29a6-4a32-8081-36d7416848b2&query=mie+goreng',
            'description' => 'Mie goreng praktis dengan sayur, telur, dan bumbu sederhana.',
            'ingredients' => [
                '1 bungkus mie telur',
                '1 butir telur',
                'Sayur kol secukupnya',
                '2 siung bawang putih',
                '2 sdm kecap manis',
                'Garam secukupnya',
            ],
            'steps' => [
                'Rebus mie hingga matang, lalu tiriskan.',
                'Tumis bawang putih hingga harum.',
                'Masukkan telur dan sayur.',
                'Tambahkan mie dan kecap.',
                'Aduk rata hingga matang.',
                'Sajikan selagi hangat.',
            ],
        ],
    ];

    public function home()
    {
        return view('recipes.home', [
            'recipes' => $this->recipes,
        ]);
    }

    public function detail(string $id)
    {
        if (!isset($this->recipes[$id])) {
            abort(404);
        }

        return view('recipes.detail', [
            'recipe' => $this->recipes[$id],
        ]);
    }
}