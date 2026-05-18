<?php

namespace App\Http\Controllers;

class RecipeController extends Controller
{
    private array $recipes = [
        'cheesecake' => [
            'id' => 'cheesecake',
            'title' => 'Cheesecake',
            'image_url' => 'https://img.magnific.com/free-photo/side-view-cheesecake-with-cherry-jelly-top-white-plate_141793-2955.jpg?t=st=1779114456~exp=1779118056~hmac=f7bb0f60ffd18e61de90170a3103da28c33f07fd749161abd64ecea6848962dc&w=1480',
            'source' => 'https://www.magnific.com/',
            'description' => 'Cheesecake sederhana dengan tekstur lembut, creamy, dan rasa manis yang pas.',
            'ingredients' => [
                '200 gram biskuit marie atau digestive biscuit',
                '80 gram mentega cair',
                '400 gram cream cheese',
                '120 gram gula pasir',
                '2 butir telur',
                '150 ml whipping cream',
                '1 sdm air lemon',
                '1 sdt vanilla extract',
                '1 sdm tepung maizena',
            ],
            'steps' => [
                'Hancurkan biskuit hingga halus, lalu campurkan dengan mentega cair.',
                'Tekan campuran biskuit ke dasar loyang sampai padat.',
                'Kocok cream cheese dan gula sampai lembut.',
                'Masukkan telur satu per satu sambil diaduk perlahan.',
                'Tambahkan whipping cream, air lemon, vanilla extract, dan tepung maizena.',
                'Tuang adonan ke atas base biskuit.',
                'Panggang pada suhu 160°C selama 45 sampai 55 menit.',
                'Dinginkan pada suhu ruang, lalu simpan di kulkas minimal 4 jam sebelum disajikan.',
            ],
        ],

        'cupcake' => [
            'id' => 'cupcake',
            'title' => 'Cupcake',
            'image_url' => 'https://img.magnific.com/free-photo/chocolate-cupcake-with-white-cream-white-background_1268-31446.jpg?t=st=1779114616~exp=1779118216~hmac=f9ccd9e9709df1090d169db205fae2fd0d71c7147a4c4320474c624ed95c21cf&w=1480',
            'source' => 'https://www.magnific.com/',
            'description' => 'Cupcake lembut dengan rasa manis ringan, cocok untuk camilan atau hidangan penutup.',
            'ingredients' => [
                '150 gram tepung terigu',
                '100 gram gula pasir',
                '100 gram mentega',
                '2 butir telur',
                '100 ml susu cair',
                '1 sdt baking powder',
                '1 sdt vanilla extract',
                'Buttercream secukupnya untuk topping',
            ],
            'steps' => [
                'Kocok mentega dan gula sampai lembut.',
                'Masukkan telur satu per satu sambil terus dikocok.',
                'Tambahkan vanilla extract.',
                'Masukkan tepung terigu dan baking powder secara bertahap.',
                'Tuang susu cair, lalu aduk sampai adonan rata.',
                'Tuang adonan ke dalam cup kertas hingga tiga perempat penuh.',
                'Panggang pada suhu 170°C selama 18 sampai 22 menit.',
                'Dinginkan cupcake, lalu tambahkan buttercream di atasnya.',
            ],
        ],

        'mochi' => [
            'id' => 'mochi',
            'title' => 'Mochi',
            'image_url' => 'https://img.magnific.com/premium-photo/delicious-mochi-balls-served-bowl-with-chopsticks-textured-surface-perfect-dessert-lovers_732812-10859.jpg?w=1480',
            'source' => 'https://www.magnific.com/',
            'description' => 'Mochi kenyal dengan isian manis yang lembut, cocok untuk camilan keluarga.',
            'ingredients' => [
                '200 gram tepung ketan',
                '50 gram gula pasir',
                '200 ml air',
                '1 sdm minyak sayur',
                'Tepung maizena sangrai secukupnya',
                'Pasta kacang merah, cokelat, atau es krim untuk isian',
            ],
            'steps' => [
                'Campurkan tepung ketan, gula, air, dan minyak sayur.',
                'Aduk sampai adonan halus dan tidak bergerindil.',
                'Kukus adonan selama 20 sampai 25 menit hingga matang.',
                'Angkat adonan, lalu uleni sebentar saat masih hangat.',
                'Taburi permukaan dengan tepung maizena sangrai agar tidak lengket.',
                'Bagi adonan menjadi beberapa bagian kecil.',
                'Isi dengan pasta kacang merah, cokelat, atau es krim.',
                'Bentuk bulat, lalu sajikan.',
            ],
        ],
    ];

    public function home()
    {
        return view('recipes.home', [
            'recipes' => $this->recipes,
        ]);
    }

    public function detail(string $slug)
    {
        if (!isset($this->recipes[$slug])) {
            abort(404);
        }

        return view('recipes.detail', [
            'recipe' => $this->recipes[$slug],
        ]);
    }
}