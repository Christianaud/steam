<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EtudiantsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('etudiants')->insert([
        [
            'nom' => 'Dupont',
            'prenom' => 'Jean',
            'usager_id' => 1, // Assure-toi que l'usager existe
            'groupe_id' => 1, // Idem pour le groupe (ou null si non obligatoire)
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'nom' => 'Martin',
            'prenom' => 'Sophie',
            'usager_id' => 2,
            'groupe_id' => null, // Groupe non défini
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
    }
}
