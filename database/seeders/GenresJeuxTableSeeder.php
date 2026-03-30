<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenresJeuxTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('genres_jeux')->insert([
        // GTA V
            [
                'jeu_id' => 1,
                'genre_id' => 5, // Fantastique
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jeu_id' => 1,
                'genre_id' => 12, // Mystère
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Minecraft
            [
                'jeu_id' => 2,
                'genre_id' => 6, // Science-fiction
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jeu_id' => 2,
                'genre_id' => 13, // Réalisme
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // FIFA 25
            [
                'jeu_id' => 3,
                'genre_id' => 13, // Réalisme
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // League of Legends
            [
                'jeu_id' => 4,
                'genre_id' => 5, // Fantastique
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Call of Duty
            [
                'jeu_id' => 5,
                'genre_id' => 8, // Historique
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Among Us
            [
                'jeu_id' => 6,
                'genre_id' => 11, // Comique
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jeu_id' => 6,
                'genre_id' => 10, // Policier
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // The Witcher 3
            [
                'jeu_id' => 7,
                'genre_id' => 5, // Fantastique
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jeu_id' => 7,
                'genre_id' => 7, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Among us
            [
                'jeu_id' => 8,
                'genre_id' => 3, // Fantastique
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jeu_id' => 8,
                'genre_id' => 10, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [// COD
                'jeu_id' => 9,
                'genre_id' => 5, // Fantastique
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jeu_id' => 9,
                'genre_id' => 8, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jeu_id' => 9,
                'genre_id' => 3, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//valorant
                'jeu_id' => 10,
                'genre_id' => 4, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jeu_id' => 10,
                'genre_id' => 3, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//lol
                'jeu_id' => 11,
                'genre_id' => 2, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//lol
                'jeu_id' => 11,
                'genre_id' =>4, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//red
                'jeu_id' => 12,
                'genre_id' => 2, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//red
                'jeu_id' => 12,
                'genre_id' =>8, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//overwatch
                'jeu_id' => 13,
                'genre_id' =>4, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//red
                'jeu_id' => 13,
                'genre_id' =>3, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],
            //apex
            [//overwatch
                'jeu_id' => 14,
                'genre_id' =>4, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//red
                'jeu_id' => 14,
                'genre_id' =>3, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [//overwatch
                'jeu_id' => 15,
                'genre_id' =>6, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//red
                'jeu_id' => 15,
                'genre_id' =>12, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // rocket
            [//overwatch
                'jeu_id' => 16,
                'genre_id' =>6, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [//red
                'jeu_id' => 16,
                'genre_id' =>11, // Horreur
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
