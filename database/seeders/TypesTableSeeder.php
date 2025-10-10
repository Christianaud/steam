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
            'Jeux de société',//0
            'Jeux de cartes',//1
            'Jeux de dés',//2
            'Jeux de figurines',//3
            'Jeux de papier et de crayon',//4
            'Jeux de tuiles',//5
            'Jeux de rôle',//6
            'Jeux d’adresse',//7
            'Jeux de stratégie',//8
            'Jeux de deck-building',//9
            'Jeux de société allemands',//10
            'Jeux de société américains',//11
            'Jeux coopératifs',//12

            'Jeux d’action-aventure',//13
            'Jeux d’aventure',//14
            'Jeux d’évasion',//15
            'Jeux de combat',//16
            'Jeux de tir à la première personne',//17
            'Jeux de tir à la troisième personne',//18
            'Jeux d’arène de combat en ligne multijoueur',//19
            'Jeux de plateforme',//20
            'Jeux de stratégie en temps réel',//21
            'Jeux de rythme',//22
            'Jeux vidéo de rôle',//23
            'Jeux de simulation',//24
            'Jeux sportifs',//25
            'Jeux occasionnels',//26
            'Jeux par navigateur',//27
            'Mini-jeux',//28
            'Jeux de réalité alternative',//29
        ];

        foreach ($types as $type) {
            DB::table('types')->insert([
                'nom' => $type,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
