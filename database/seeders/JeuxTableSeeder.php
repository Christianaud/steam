<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JeuxTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jeux')->insert([
        [
            'titre' => 'EA FC2026',
            'description' => 'Un jeu de tir spatial où vous devez défendre la Terre contre des envahisseurs.',
            'dateSortie' => '26 sept. 2025',
            'demo_video' => 'galaxy_defender.mp4',
            'image' => "asset('image/pageAcceuilImage/eafc26-1.webp')",
            'url_telechargement' => 'https://jeux.local/galaxy-defender',
            'created_by' => 1,
        ],
        [
            'titre' => 'GTA 5',
            'description' => "un jeu vidéo d'action-aventure, développé par Rockstar North et édité par Rockstar Games. Il est sorti en 2013 sur PlayStation 3 et Xbox 360, en 2014 sur PlayStation 4 et Xbox One, en 2015 sur PC, en 2022 sur PlayStation 5 et Xbox Series puis en 2025 en version améliorée sur ordinateur. Le jeu fait partie de la série vidéoludique Grand Theft Auto.",
            'dateSortie' => '17 sept. 2013',
            'demo_video' => 'puzzle_world.mp4',
            'image' => "asset('image/pageAcceuilImage/gta.webp')",
            'url_telechargement' => 'https://jeux.local/puzzle-world',
            'created_by' => 2,
        ],
         [
            'titre' => 'GTA 5',
            'description' => "un jeu vidéo d'action-aventure, développé par Rockstar North et édité par Rockstar Games. Il est sorti en 2013 sur PlayStation 3 et Xbox 360, en 2014 sur PlayStation 4 et Xbox One, en 2015 sur PC, en 2022 sur PlayStation 5 et Xbox Series puis en 2025 en version améliorée sur ordinateur. Le jeu fait partie de la série vidéoludique Grand Theft Auto.",
            'dateSortie' => '17 sept. 2013',
            'demo_video' => 'puzzle_world.mp4',
            'image' => "asset('image/pageAcceuilImage/gta.webp')",
            'url_telechargement' => 'https://jeux.local/puzzle-world',
            'created_by' => 2,
        ],
         [
            'titre' => 'GTA 5',
            'description' => "un jeu vidéo d'action-aventure, développé par Rockstar North et édité par Rockstar Games. Il est sorti en 2013 sur PlayStation 3 et Xbox 360, en 2014 sur PlayStation 4 et Xbox One, en 2015 sur PC, en 2022 sur PlayStation 5 et Xbox Series puis en 2025 en version améliorée sur ordinateur. Le jeu fait partie de la série vidéoludique Grand Theft Auto.",
            'dateSortie' => '17 sept. 2013',
            'demo_video' => 'puzzle_world.mp4',
            'image' => "asset('image/pageAcceuilImage/gta.webp')",
            'url_telechargement' => 'https://jeux.local/puzzle-world',
            'created_by' => 2,
        ],
         [
            'titre' => 'GTA 5',
            'description' => "un jeu vidéo d'action-aventure, développé par Rockstar North et édité par Rockstar Games. Il est sorti en 2013 sur PlayStation 3 et Xbox 360, en 2014 sur PlayStation 4 et Xbox One, en 2015 sur PC, en 2022 sur PlayStation 5 et Xbox Series puis en 2025 en version améliorée sur ordinateur. Le jeu fait partie de la série vidéoludique Grand Theft Auto.",
            'dateSortie' => '17 sept. 2013',
            'demo_video' => 'puzzle_world.mp4',
            'image' => "asset('image/pageAcceuilImage/gta.webp')",
            'url_telechargement' => 'https://jeux.local/puzzle-world',
            'created_by' => 2,
        ],
         [
            'titre' => 'GTA 5',
            'description' => "un jeu vidéo d'action-aventure, développé par Rockstar North et édité par Rockstar Games. Il est sorti en 2013 sur PlayStation 3 et Xbox 360, en 2014 sur PlayStation 4 et Xbox One, en 2015 sur PC, en 2022 sur PlayStation 5 et Xbox Series puis en 2025 en version améliorée sur ordinateur. Le jeu fait partie de la série vidéoludique Grand Theft Auto.",
            'dateSortie' => '17 sept. 2013',
            'demo_video' => 'puzzle_world.mp4',
            'image' => "asset('image/pageAcceuilImage/gta.webp')",
            'url_telechargement' => 'https://jeux.local/puzzle-world',
            'created_by' => 2,
        ],
      ]);
    }
}
