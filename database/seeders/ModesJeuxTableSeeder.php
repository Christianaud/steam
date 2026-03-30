<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModesJeuxTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('modes_jeux')->insert([
            // GTA V
            ['jeu_id' => 1, 'mode_id' => 1, 'created_at' => now(), 'updated_at' => now()], // Solo
            ['jeu_id' => 1, 'mode_id' => 2, 'created_at' => now(), 'updated_at' => now()], // Multijoueur
            ['jeu_id' => 1, 'mode_id' => 4, 'created_at' => now(), 'updated_at' => now()], // En ligne

            // Minecraft
            ['jeu_id' => 2, 'mode_id' => 1, 'created_at' => now(), 'updated_at' => now()], // Solo
            ['jeu_id' => 2, 'mode_id' => 3, 'created_at' => now(), 'updated_at' => now()], // Coopératif
            ['jeu_id' => 2, 'mode_id' => 11, 'created_at' => now(), 'updated_at' => now()], // Survie
            ['jeu_id' => 2, 'mode_id' => 12, 'created_at' => now(), 'updated_at' => now()], // Créatif

            // FIFA 25
            ['jeu_id' => 3, 'mode_id' => 2, 'created_at' => now(), 'updated_at' => now()], // Multijoueur
            ['jeu_id' => 3, 'mode_id' => 6, 'created_at' => now(), 'updated_at' => now()], // Compétitif
            ['jeu_id' => 3, 'mode_id' => 5, 'created_at' => now(), 'updated_at' => now()], // Local

            // League of Legends
            ['jeu_id' => 4, 'mode_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 4, 'mode_id' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 4, 'mode_id' => 4, 'created_at' => now(), 'updated_at' => now()],

            // Call of Duty
            ['jeu_id' => 5, 'mode_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 5, 'mode_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 5, 'mode_id' => 8, 'created_at' => now(), 'updated_at' => now()], // Battle Royale

            // Among Us
            ['jeu_id' => 6, 'mode_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 6, 'mode_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 6, 'mode_id' => 4, 'created_at' => now(), 'updated_at' => now()],

            ['jeu_id' => 7, 'mode_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 7, 'mode_id' => 10, 'created_at' => now(), 'updated_at' => now()], // Mode Histoire

            ['jeu_id' => 8, 'mode_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 8, 'mode_id' => 3, 'created_at' => now(), 'updated_at' => now()], // Mode Histoire
            ['jeu_id' => 8, 'mode_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 8, 'mode_id' => 4, 'created_at' => now(), 'updated_at' => now()], // Mode Histoire

            ['jeu_id' => 9, 'mode_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 9, 'mode_id' => 2, 'created_at' => now(), 'updated_at' => now()], // Mode Histoire
            ['jeu_id' => 9, 'mode_id' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 9, 'mode_id' => 7, 'created_at' => now(), 'updated_at' => now()], // Mode Histoire

            ['jeu_id' => 10, 'mode_id' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 10, 'mode_id' => 6, 'created_at' => now(), 'updated_at' => now()], // Mode Histoire

            ['jeu_id' => 11, 'mode_id' => 8, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' =>11, 'mode_id' => 10, 'created_at' => now(), 'updated_at' => now()], // Mode Histoire

            ['jeu_id' => 12, 'mode_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 12, 'mode_id' => 10, 'created_at' => now(), 'updated_at' => now()], // Mode Histoire

            ['jeu_id' => 13, 'mode_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 13, 'mode_id' => 10, 'created_at' => now(), 'updated_at' => now()], // Mode Histoire
            ['jeu_id' => 13, 'mode_id' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 14, 'mode_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 14, 'mode_id' => 10, 'created_at' => now(), 'updated_at' => now()], // Mode Histoire
            ['jeu_id' => 14, 'mode_id' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 15, 'mode_id' => 11, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 15, 'mode_id' => 10, 'created_at' => now(), 'updated_at' => now()], // Mode Histoire

            ['jeu_id' => 16, 'mode_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['jeu_id' => 16, 'mode_id' => 10, 'created_at' => now(), 'updated_at' => now()], // Mode Histoire
        ]);
    }
}
