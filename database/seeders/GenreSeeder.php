<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Genre::factory()
            ->count(6)
            ->sequence(
                ['name' => 'Fiksi'],
                ['name' => 'Drama'],
                ['name' => 'Sejarah'],
                ['name' => 'Fantasi'],
                ['name' => 'Filsafat'],
                ['name' => 'Petualangan'],
            )
            ->create();
    }
}
