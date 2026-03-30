<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenresTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('genres')->insert([
            ['nom' => 'Jeux de société allemands'],
            ['nom' => 'Jeux de société américains'],
            ['nom' => 'Jeux d’évasion'],
            ['nom' => 'Jeux de réalité alternative'],
            ['nom' => 'Fantastique'],
            ['nom' => 'Science-fiction'],
            ['nom' => 'Horreur'],
            ['nom' => 'Historique'],
            ['nom' => 'Post-apocalyptique'],
            ['nom' => 'Policier'],
            ['nom' => 'Comique'],
            ['nom' => 'Mystère'],
            ['nom' => 'Réalisme'],
        ]);
    }
}
