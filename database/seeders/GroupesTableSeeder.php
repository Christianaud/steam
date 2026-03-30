<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GroupesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('groupes')->insert([
        [
            'code' => '420-433-RI',
            'nom' => 'Réalité virtuelle',
            'session' => 'Gr2. 2025',
            'prof_id' => 1, // Lier au Dave
        ],
        [
            'code' => '420-234-PO',
            'nom' => 'Programmation de jeux vidéos',
            'session' => 'Gr1. 2025',
            'prof_id' => 2, // Lier Marine
        ],
        [
            'code' => '420-433-RI',
            'nom' => 'Réalité virtuelle',
            'session' => 'Gr1. 2024',
            'prof_id' => 3, // Lier Rioux
        ],
        [
            'code' => '420-234-PO',
            'nom' => 'Programmation de jeux vidéos',
            'session' => 'Gr2. 2023',
            'prof_id' => 4, // Lier David
        ],
        [
            'code' => '420-433-RI',
            'nom' => 'Réalité virtuelle',
            'session' => 'Gr3. 2024',
            'prof_id' => 5, // Lier Fauché
        ],
        [
            'code' => '420-234-PO',
            'nom' => 'Programmation de jeux vidéos',
            'session' => 'Gr2. 2025',
            'prof_id' => 1, // Lier a Dave
        ],
    ]);
    }
}
