<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class CategoriesJeuxTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories_jeux')->insert([
        
    // EA FC 2026
        ['jeu_id' => 1, 'categorie_id' => 1, 'created_at' => now(), 'updated_at' => now()], // AAA
    ['jeu_id' => 1, 'categorie_id' => 5, 'created_at' => now(), 'updated_at' => now()], // Hardcore
    ['jeu_id' => 1, 'categorie_id' => 6, 'created_at' => now(), 'updated_at' => now()], // Arcade

    // GTA 5
    ['jeu_id' => 2, 'categorie_id' => 1, 'created_at' => now(), 'updated_at' => now()], // AAA
    ['jeu_id' => 2, 'categorie_id' => 5, 'created_at' => now(), 'updated_at' => now()], // Hardcore

    // F1 24
    ['jeu_id' => 3, 'categorie_id' => 1, 'created_at' => now(), 'updated_at' => now()], // AAA
    ['jeu_id' => 3, 'categorie_id' => 6, 'created_at' => now(), 'updated_at' => now()], // Arcade
    ['jeu_id' => 3, 'categorie_id' => 5, 'created_at' => now(), 'updated_at' => now()], // Hardcore

    // The Witcher 3
    ['jeu_id' => 4, 'categorie_id' => 1, 'created_at' => now(), 'updated_at' => now()], // AAA
    ['jeu_id' => 4, 'categorie_id' => 5, 'created_at' => now(), 'updated_at' => now()], // Hardcore

    // Fortnite
    ['jeu_id' => 5, 'categorie_id' => 1, 'created_at' => now(), 'updated_at' => now()], // AAA
    ['jeu_id' => 5, 'categorie_id' => 6, 'created_at' => now(), 'updated_at' => now()], // Arcade
    ['jeu_id' => 5, 'categorie_id' => 4, 'created_at' => now(), 'updated_at' => now()], // Casual

    // Minecraft
    ['jeu_id' => 6, 'categorie_id' => 2, 'created_at' => now(), 'updated_at' => now()], // Indépendant
    ['jeu_id' => 6, 'categorie_id' => 6, 'created_at' => now(), 'updated_at' => now()], // Arcade
    ['jeu_id' => 6, 'categorie_id' => 8, 'created_at' => now(), 'updated_at' => now()], // Familial

    // Cyberpunk 2077
    ['jeu_id' => 7, 'categorie_id' => 1, 'created_at' => now(), 'updated_at' => now()], // AAA
    ['jeu_id' => 7, 'categorie_id' => 5, 'created_at' => now(), 'updated_at' => now()], // Hardcore

    // Among Us
    ['jeu_id' => 8, 'categorie_id' => 2, 'created_at' => now(), 'updated_at' => now()], // Indépendant
    ['jeu_id' => 8, 'categorie_id' => 4, 'created_at' => now(), 'updated_at' => now()], // Casual
    ['jeu_id' => 8, 'categorie_id' => 8, 'created_at' => now(), 'updated_at' => now()], // Familial

    // Call of Duty: MW II
    ['jeu_id' => 9, 'categorie_id' => 1, 'created_at' => now(), 'updated_at' => now()], // AAA
    ['jeu_id' => 9, 'categorie_id' => 5, 'created_at' => now(), 'updated_at' => now()], // Hardcore

    // Valorant
    ['jeu_id' => 10, 'categorie_id' => 1, 'created_at' => now(), 'updated_at' => now()], // AAA
    ['jeu_id' => 10, 'categorie_id' => 5, 'created_at' => now(), 'updated_at' => now()], // Hardcore

    // League of Legends
    ['jeu_id' => 11, 'categorie_id' => 1, 'created_at' => now(), 'updated_at' => now()], // AAA
    ['jeu_id' => 11, 'categorie_id' => 5, 'created_at' => now(), 'updated_at' => now()], // Hardcore
    ['jeu_id' => 11, 'categorie_id' => 4, 'created_at' => now(), 'updated_at' => now()], // Casual

    // Red Dead Redemption 2
    ['jeu_id' => 12, 'categorie_id' => 1, 'created_at' => now(), 'updated_at' => now()], // AAA
    ['jeu_id' => 12, 'categorie_id' => 5, 'created_at' => now(), 'updated_at' => now()], // Hardcore

    // Overwatch 2
    ['jeu_id' => 13, 'categorie_id' => 1, 'created_at' => now(), 'updated_at' => now()], // AAA
    ['jeu_id' => 13, 'categorie_id' => 4, 'created_at' => now(), 'updated_at' => now()], // Casual
    ['jeu_id' => 13, 'categorie_id' => 6, 'created_at' => now(), 'updated_at' => now()], // Arcade

    // Apex Legends
    ['jeu_id' => 14, 'categorie_id' => 1, 'created_at' => now(), 'updated_at' => now()], // AAA
    ['jeu_id' => 14, 'categorie_id' => 5, 'created_at' => now(), 'updated_at' => now()], // Hardcore

    // Zelda BOTW
    ['jeu_id' => 15, 'categorie_id' => 1, 'created_at' => now(), 'updated_at' => now()], // AAA
    ['jeu_id' => 15, 'categorie_id' => 8, 'created_at' => now(), 'updated_at' => now()], // Familial

    // Rocket League
    ['jeu_id' => 16, 'categorie_id' => 1, 'created_at' => now(), 'updated_at' => now()], // AAA
    ['jeu_id' => 16, 'categorie_id' => 6, 'created_at' => now(), 'updated_at' => now()], // Arcade
    ['jeu_id' => 16, 'categorie_id' => 8, 'created_at' => now(), 'updated_at' => now()], // Familial


        // etc.
        ]);
    }
}

