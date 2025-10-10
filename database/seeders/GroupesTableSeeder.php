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
            'code' => '420-4334-RI',
            'nom' => 'Réalité virtuelle',
            'session' => 'Gr2. 2025',
            'prof_id' => 1, // Lier au 1er prof (sera créé après)
        ],
        [
            'code' => '420-2345-PO',
            'nom' => 'Programmation de jeux vidéos',
            'session' => 'Gr1. 2025',
            'prof_id' => 2, // Lier au 2e prof
        ],
        [
            'code' => '420-4334-RI',
            'nom' => 'Réalité virtuelle',
            'session' => 'Gr1. 2024',
            'prof_id' => 1, // Lier au 1er prof (sera créé après)
        ],
        [
            'code' => '420-2345-PO',
            'nom' => 'Programmation de jeux vidéos',
            'session' => 'Gr2. 2023',
            'prof_id' => 2, // Lier au 2e prof
        ],
        [
            'code' => '420-4334-RI',
            'nom' => 'Réalité virtuelle',
            'session' => 'Gr3. 2024',
            'prof_id' => 1, // Lier au 1er prof (sera créé après)
        ],
        [
            'code' => '420-2345-PO',
            'nom' => 'Programmation de jeux vidéos',
            'session' => 'Gr2. 2025',
            'prof_id' => 2, // Lier au 2e prof
        ],
    ]);
    }
}
