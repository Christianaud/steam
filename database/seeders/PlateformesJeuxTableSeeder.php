<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class PlateformesJeuxTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('plateformes_jeux')->insert([
        // EA FC 2026
            ['jeu_id' => 1, 'plateforme_id' => 1, 'created_at' => now(), 'updated_at' => now()], // PC
            ['jeu_id' => 1, 'plateforme_id' => 3, 'created_at' => now(), 'updated_at' => now()], // PS5
            ['jeu_id' => 1, 'plateforme_id' => 5, 'created_at' => now(), 'updated_at' => now()], // Xbox Series

            // GTA V
            ['jeu_id' => 2, 'plateforme_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 2, 'plateforme_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 2, 'plateforme_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 2, 'plateforme_id' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 2, 'plateforme_id' => 5, 'created_at' => now(), 'updated_at' => now()],

            // F1 24
            ['jeu_id' => 3, 'plateforme_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 3, 'plateforme_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 3, 'plateforme_id' => 5, 'created_at' => now(), 'updated_at' => now()],

            // The Witcher 3
            ['jeu_id' => 4, 'plateforme_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 4, 'plateforme_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 4, 'plateforme_id' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 4, 'plateforme_id' => 6, 'created_at' => now(), 'updated_at' => now()], // Switch

            // Fortnite
            ['jeu_id' => 5, 'plateforme_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 5, 'plateforme_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 5, 'plateforme_id' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 5, 'plateforme_id' => 7, 'created_at' => now(), 'updated_at' => now()], // Android
            ['jeu_id' => 5, 'plateforme_id' => 8, 'created_at' => now(), 'updated_at' => now()], // iOS

            // Minecraft
            ['jeu_id' => 6, 'plateforme_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 6, 'plateforme_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 6, 'plateforme_id' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 6, 'plateforme_id' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 6, 'plateforme_id' => 7, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 6, 'plateforme_id' => 8, 'created_at' => now(), 'updated_at' => now()],

            // Cyberpunk 2077
            ['jeu_id' => 7, 'plateforme_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 7, 'plateforme_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 7, 'plateforme_id' => 5, 'created_at' => now(), 'updated_at' => now()],

            // Among Us
            ['jeu_id' => 8, 'plateforme_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 8, 'plateforme_id' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 8, 'plateforme_id' => 7, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 8, 'plateforme_id' => 8, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 8, 'plateforme_id' => 11, 'created_at' => now(), 'updated_at' => now()], // Web

            // Valorant
            ['jeu_id' => 9, 'plateforme_id' => 1, 'created_at' => now(), 'updated_at' => now()],

            // League of Legends
            ['jeu_id' => 10, 'plateforme_id' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Red Dead Redemption 2
            ['jeu_id' => 11, 'plateforme_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 11, 'plateforme_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 11, 'plateforme_id' => 5, 'created_at' => now(), 'updated_at' => now()],

            // Overwatch 2
            ['jeu_id' => 12, 'plateforme_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 12, 'plateforme_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 12, 'plateforme_id' => 5, 'created_at' => now(), 'updated_at' => now()],

            // Apex Legends
            ['jeu_id' => 13, 'plateforme_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 13, 'plateforme_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 13, 'plateforme_id' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 13, 'plateforme_id' => 6, 'created_at' => now(), 'updated_at' => now()],

            // Zelda: BOTW
            ['jeu_id' => 14, 'plateforme_id' => 6, 'created_at' => now(), 'updated_at' => now()],

            // Rocket League
            ['jeu_id' => 15, 'plateforme_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 15, 'plateforme_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 15, 'plateforme_id' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 15, 'plateforme_id' => 6, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
