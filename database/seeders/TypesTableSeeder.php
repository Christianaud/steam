<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['nom' => 'Jeux de rôle'],
            ['nom' => 'Jeux d’adresse'],
            ['nom' => 'Jeux de stratégie'],
            ['nom' => 'Jeux de deck-building'],
            ['nom' => 'Jeux d’action-aventure'],
            ['nom' => 'Jeux d’aventure'],
            ['nom' => 'Jeux de combat'],
            ['nom' => 'Jeux de tir à la première personne'],
            ['nom' => 'Jeux de tir à la troisième personne'],
            ['nom' => 'Jeux d’arène de combat en ligne multijoueur'],
            ['nom' => 'Jeux de plateforme'],
            ['nom' => 'Jeux de stratégie en temps réel'],
            ['nom' => 'Jeux de rythme'],
            ['nom' => 'Jeux vidéo de rôle'],
            ['nom' => 'Jeux de simulation'],
            ['nom' => 'Jeux sportifs'],
            ['nom' => 'Action'],
            ['nom' => 'Aventure'],
            ['nom' => 'FPS'],
            ['nom' => 'TPS'],
            ['nom' => 'MOBA'],
            ['nom' => 'Stratégie'],
            ['nom' => 'Rogue-like'],
            ['nom' => 'Infiltration'],
            ['nom' => 'Puzzle'],
            ['nom' => 'Sandbox'],
            ['nom' => 'MMORPG'],
        ];

        DB::table('types')->insert($types);
    }
}
