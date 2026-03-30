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
        [// eafc 26-Dave
            'jeu_id' => 1,
            'etudiant_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 1,
            'etudiant_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 1,
            'etudiant_id' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [// gta-Dave
            'jeu_id' => 2,
            'etudiant_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 2,
            'etudiant_id' => 5,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 2,
            'etudiant_id' => 7,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [//f1-Marie
            'jeu_id' => 3,
            'etudiant_id' => 7,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 3,
            'etudiant_id' => 9,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 3,
            'etudiant_id' => 13,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 3,
            'etudiant_id' => 14,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [//witcher-Marie
            'jeu_id' => 4,
            'etudiant_id' => 15,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 4,
            'etudiant_id' => 8,
            'created_at' => now(),
            'updated_at' => now(),
        ],

        [
            'jeu_id' => 4,
            'etudiant_id' => 11,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 4,
            'etudiant_id' => 12,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [//fornite-Rioux
            'jeu_id' => 5,
            'etudiant_id' => 17,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 5,
            'etudiant_id' => 18,
            'created_at' => now(),
            'updated_at' => now(),
        ],

        [
            'jeu_id' => 5,
            'etudiant_id' => 19,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 5,
            'etudiant_id' => 20,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [//minecraft-Rioux
            'jeu_id' => 6,
            'etudiant_id' => 15,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 6,
            'etudiant_id' => 16,
            'created_at' => now(),
            'updated_at' => now(),
        ],

        [
            'jeu_id' => 6,
            'etudiant_id' => 19,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 6,
            'etudiant_id' => 18,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [//cyberpunk-Dave
            'jeu_id' => 7,
            'etudiant_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 7,
            'etudiant_id' => 7,
            'created_at' => now(),
            'updated_at' => now(),
        ],

        [
            'jeu_id' => 7,
            'etudiant_id' => 5,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 7,
            'etudiant_id' => 4,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [//Amongus-David
            'jeu_id' => 8,
            'etudiant_id' => 23,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 8,
            'etudiant_id' => 28,
            'created_at' => now(),
            'updated_at' => now(),
        ],

        [
            'jeu_id' => 8,
            'etudiant_id' => 25,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 8,
            'etudiant_id' => 24,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [//call of duty-David
            'jeu_id' => 9,
            'etudiant_id' => 26,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 9,
            'etudiant_id' => 22,
            'created_at' => now(),
            'updated_at' => now(),
        ],

        [
            'jeu_id' => 9,
            'etudiant_id' => 24,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 9,
            'etudiant_id' => 27,
            'created_at' => now(),
            'updated_at' => now(),
        ],

        [//valorant-David
            'jeu_id' => 10,
            'etudiant_id' => 27,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 10,
            'etudiant_id' => 23,
            'created_at' => now(),
            'updated_at' => now(),
        ],

        [
            'jeu_id' => 10,
            'etudiant_id' => 24,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 10,
            'etudiant_id' => 22,
            'created_at' => now(),
            'updated_at' => now(),
        ],

        [//lol-Faucher
            'jeu_id' => 11,
            'etudiant_id' => 29,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 11,
            'etudiant_id' => 35,
            'created_at' => now(),
            'updated_at' => now(),
        ],

        [
            'jeu_id' => 11,
            'etudiant_id' => 32,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 11,
            'etudiant_id' => 30,
            'created_at' => now(),
            'updated_at' => now(),
        ],

        [//red-Faucher
            'jeu_id' => 12,
            'etudiant_id' => 29,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 12,
            'etudiant_id' => 33,
            'created_at' => now(),
            'updated_at' => now(),
        ],

        [
            'jeu_id' => 12,
            'etudiant_id' => 31,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'jeu_id' => 12,
            'etudiant_id' => 30,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        

    ]);
    }
}
