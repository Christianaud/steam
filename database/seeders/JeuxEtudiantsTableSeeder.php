<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JeuxEtudiantsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jeux_etudiants')->insert([
        [
            'jeu_id' => 1,
            'etudiant_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 2,
            'etudiant_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
    }
}
