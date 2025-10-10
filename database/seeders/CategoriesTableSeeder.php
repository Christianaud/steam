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
            'FPS',
            'RPG',
            'Hack and slash',
            'MOBA',
            'MMORPG',
            'Solo',
            'Multijoueur',
            'Coopératif',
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
