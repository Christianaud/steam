<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('modes')->insert([
            ['nom' => 'Solo'],
            ['nom' => 'Multijoueur'],
    ['nom' => 'Coopératif'],
    ['nom' => 'En ligne'],
    ['nom' => 'Local'],
    ['nom' => 'Compétitif'],
    ['nom' => 'Campagne'],
    ['nom' => 'Battle Royale'],
    ['nom' => 'Sandbox'],
    ['nom' => 'Mode Histoire'],
    ['nom' => 'Mode Survie'],
    ['nom' => 'Mode Créatif'],
    ['nom' => 'Mode Arcade'],
        ]);
    }
}
