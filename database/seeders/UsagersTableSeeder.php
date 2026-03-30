<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsagersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('usagers')->insert([
        [
            'login' => 'adminuser',
            'email' => 'admin@example.com',
            'password' => Hash::make('Admin1234'),
            'role' => 'admin',
            'avatar' => 'admin.png',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'login' => 'davon',
            'email' => 'davon@example.com', // ou null
            'password' => Hash::make('prof123'),
            'role' => 'etudiant',
            'avatar' => 'avatars/prof1.png',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'login' => 'marie',
            'email' => 'marie@example.com', // ou null
            'password' => Hash::make('prof234'),
            'role' => 'admin',
            'avatar' => 'avatars/prof2.png',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'login' => 'Max',
            'email' => 'max@example.com', // ou null
            'password' => Hash::make('prof123'),
            'role' => 'admin',
            'avatar' => 'avatars/prof3.png',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'login' => 'david',
            'email' => 'david@example.com', // ou null
            'password' => Hash::make('prof234'),
            'role' => 'admin',
            'avatar' => 'avatars/prof4.png',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'login' => 'rioux',
            'email' => 'rioux@example.com', // ou null
            'password' => Hash::make('prof123'),
            'role' => 'admin',
            'avatar' => 'avatars/prof5.png',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'login' => 'jean',
            'email' => 'jean@example.com', // ou null
            'password' => Hash::make('etud123'),
            'role' => 'visiteur',
            'avatar' => 'avatars/etudiant1.png',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'login' => 'sophie',
            'email' => 'sophie@example.com', // ou null
            'password' => Hash::make('etud234'),
            'role' => 'visiteur',
            'avatar' => 'avatars/etudiant2.png',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
        'login' => 'thierry',
        'email' => 'thierry@example.com',
        'password' => Hash::make('etud345'),
        'role' => 'visiteur',
        'avatar' => 'avatars/etudiant3.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'login' => 'camille',
        'email' => 'camille@example.com',
        'password' => Hash::make('etud456'),
        'role' => 'visiteur',
        'avatar' => 'avatars/etudiant4.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'login' => 'emile',
        'email' => 'emile@example.com',
        'password' => Hash::make('etud567'),
        'role' => 'visiteur',
        'avatar' => 'avatars/etudiant5.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'login' => 'lucie',
        'email' => 'lucie@example.com',
        'password' => Hash::make('etud678'),
        'role' => 'visiteur',
        'avatar' => 'avatars/etudiant6.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'login' => 'alexandre',
        'email' => 'alexandre@example.com',
        'password' => Hash::make('etud789'),
        'role' => 'visiteur',
        'avatar' => 'avatars/etudiant7.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'login' => 'chloe',
        'email' => 'chloe@example.com',
        'password' => Hash::make('etud890'),
        'role' => 'visiteur',
        'avatar' => 'avatars/etudiant8.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'login' => 'nathan',
        'email' => 'nathan@example.com',
        'password' => Hash::make('etud901'),
        'role' => 'admin',
        'avatar' => 'avatars/etudiant9.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'login' => 'mia',
        'email' => 'mia@example.com',
        'password' => Hash::make('etud012'),
        'role' => 'admin',
        'avatar' => 'avatars/etudiant10.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'login' => 'julien',
        'email' => 'julien@example.com',
        'password' => Hash::make('etud345'),
        'role' => 'admin',
        'avatar' => 'avatars/etudiant11.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'login' => 'elodie',
        'email' => 'elodie@example.com',
        'password' => Hash::make('etud456'),
        'role' => 'visiteur',
        'avatar' => 'avatars/etudiant12.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'login' => 'isabelle',
        'email' => 'isabelle@example.com',
        'password' => Hash::make('etud567'),
        'role' => 'visiteur',
        'avatar' => 'avatars/etudiant13.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'login' => 'olivier',
        'email' => 'olivier@example.com',
        'password' => Hash::make('etud678'),
        'role' => 'admin',
        'avatar' => 'avatars/etudiant14.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // USAGER ID = 21
    [
        'login' => 'dupont',
        'email' => 'dupont@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 22
    [
        'login' => 'martin',
        'email' => 'martin@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 23
    [
        'login' => 'nguyen',
        'email' => 'nguyen@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 24
    [
        'login' => 'roy',
        'email' => 'roy@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 25
    [
        'login' => 'bernard',
        'email' => 'bernard@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 26
    [
        'login' => 'lambert',
        'email' => 'lambert@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 27
    [
        'login' => 'rousseau',
        'email' => 'rousseau@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 28
    [
        'login' => 'gagnon',
        'email' => 'gagnon@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 29
    [
        'login' => 'tremblay',
        'email' => 'tremblay@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 30
    [
        'login' => 'bouchard',
        'email' => 'bouchard@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 31
    [
        'login' => 'lefebvre',
        'email' => 'lefebvre@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 32
    [
        'login' => 'gauthier',
        'email' => 'gauthier@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 33
    [
        'login' => 'lea',
        'email' => 'lea@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 34
    [
        'login' => 'bergeron',
        'email' => 'bergeron@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 35
    [
        'login' => 'fortin',
        'email' => 'fortin@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

     // 36
    [
        'login' => 'mia2',
        'email' => 'mia2@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 37
    [
        'login' => 'julien2',
        'email' => 'julien2@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 38
    [
        'login' => 'elodie2',
        'email' => 'elodie2@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 39
    [
        'login' => 'zoe',
        'email' => 'zoe@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 40
    [
        'login' => 'felix',
        'email' => 'felix@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 41
    [
        'login' => 'sarah',
        'email' => 'sarah@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 42
    [
        'login' => 'maxime',
        'email' => 'maxime2@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 43
    [
        'login' => 'olivia',
        'email' => 'olivia@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 44
    [
        'login' => 'william',
        'email' => 'william@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 45
    [
        'login' => 'charlotte',
        'email' => 'charlotte@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 46
    [
        'login' => 'benjamin',
        'email' => 'benjamin@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 47
    [
        'login' => 'jade',
        'email' => 'jade@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 48
    [
        'login' => 'nicolas',
        'email' => 'nicolas@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 49
    [
        'login' => 'elizabeth',
        'email' => 'elizabeth@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 50
    [
        'login' => 'gabriel',
        'email' => 'gabriel2@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 51
    [
        'login' => 'alice',
        'email' => 'alice@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 52
    [
        'login' => 'raphael',
        'email' => 'raphael@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 53
    [
        'login' => 'maelle',
        'email' => 'maelle@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 54
    [
        'login' => 'louis',
        'email' => 'louis@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 55
    [
        'login' => 'rosalie',
        'email' => 'rosalie@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 56
    [
        'login' => 'adam',
        'email' => 'adam2@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 57
    [
        'login' => 'ines',
        'email' => 'ines@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 58
    [
        'login' => 'noah',
        'email' => 'noah@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 59
    [
        'login' => 'lilou',
        'email' => 'lilou@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 60
    [
        'login' => 'jacob',
        'email' => 'jacob@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 61
    [
        'login' => 'eva',
        'email' => 'eva@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 62
    [
        'login' => 'mathis',
        'email' => 'mathis@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 63
    [
        'login' => 'isabelle2',
        'email' => 'isabelle2@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // 64
    [
        'login' => 'olivier2',
        'email' => 'olivier2@example.com',
        'password' => Hash::make('etud123'),
        'role' => 'etudiant',
        'avatar' => 'avatars/default.png',
        'created_at' => now(),
        'updated_at' => now(),
    ],

    ]);
    }
}
