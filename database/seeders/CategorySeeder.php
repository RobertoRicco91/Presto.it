<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public $categories = [
        'Arredamento',
        'Giardinaggio',
        'Elettronica',
        'Cucina',
        'Abbigliamento',
        'Bambini',
        'Libri',
        'Musica',
        'Animali domestici',
        'Sport',
    ];
    public function run(): void
    {
        foreach ($this->categories as $category) {
            Category::create([
                'name' => $category
            ]);
        }
    }
}
