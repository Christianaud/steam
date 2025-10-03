<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GroupsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('groups')->insert([
        [
            'code' => '420-434-RI',
            'nom_groupe' => 'Réalité Virtuelle',
            'annee' => 2025,
        ],
        [
            'code' => '420-568-RI',
            'nom_groupe' => 'Jeux Vidéo',
            'annee' => 2025,
        ]
    ]);
    }
}
