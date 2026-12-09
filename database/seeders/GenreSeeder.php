<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'Aventura',
            'Biografía',
            'Ciencia Ficción',
            'Drama',
            'Educación',
            'Ensayo',
            'Fantasía',
            'Filosofía',
            'Historia',
            'Humor',
            'Infantil',
            'Misterio',
            'Novela',
            'Poesía',
            'Policial',
            'Romance',
            'Suspenso',
            'Terror',
            'Autoayuda',
            'Otros',
        ];

        foreach ($genres as $genre) {
            Genre::firstOrCreate([
                'name' => $genre,
            ]);
        }
    }
}
