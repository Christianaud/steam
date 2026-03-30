<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'AAA',
            'Indépendant',
            'Educatif',
            'Casual',
            'Hardcore',
            'Arcade',
            'Serious Game',
            'Familial',
            'Jeux de société',
            'Jeux de cartes',
            'Jeux de dés',
            'Jeux de figurines',
            'Jeux de papier et de crayon',
            'Jeux de tuiles',
            'Jeux occasionnels',
            'Mini-jeux'
        ];

        foreach ($categories as $categorie) {
            DB::table('categories')->insert([
                'nom' => $categorie,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
