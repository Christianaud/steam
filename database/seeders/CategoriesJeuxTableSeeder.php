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
            [
            'jeu_id' => 1,
            'categorie_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 1,
            'categorie_id' => 6,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 2,
            'categorie_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 2,
            'categorie_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 2,
            'categorie_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 2,
            'categorie_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 2,
            'categorie_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 2,
            'categorie_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 2,
            'categorie_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 2,
            'categorie_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 2,
            'categorie_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 2,
            'categorie_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 2,
            'categorie_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 2,
            'categorie_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],

        // etc.
        ]);
    }
}

