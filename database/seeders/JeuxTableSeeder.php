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
            'url_telechargement' => 'https://jeux.local/galaxy-defender',
            'type_id' => 25, // Multijoueur
        ],
        [
            'titre' => 'GTA 5',
            'description' => "un jeu vidéo d'action-aventure, développé par Rockstar North et édité par Rockstar Games. Il est sorti en 2013 sur PlayStation 3 et Xbox 360, en 2014 sur PlayStation 4 et Xbox One, en 2015 sur PC, en 2022 sur PlayStation 5 et Xbox Series puis en 2025 en version améliorée sur ordinateur. Le jeu fait partie de la série vidéoludique Grand Theft Auto.",
            'dateSortie' => '17 sept. 2013',
            'url_telechargement' => 'https://jeux.local/puzzle-world',
            'type_id' => 13, // Solo
        ],
        [
            'titre' => 'The Witcher 3: Wild Hunt',
            'description' => 'Un RPG narratif en monde ouvert avec des combats épiques et une histoire immersive.',
            'dateSortie' => '19 mai 2015',
            'url_telechargement' => 'https://jeux.local/witcher3',
            'type_id' => 23, // Solo
        ],
        [
            'titre' => 'Fortnite',
            'description' => 'Un jeu battle royale multijoueur avec des mécaniques de construction uniques.',
            'dateSortie' => '25 juil. 2017',
            'url_telechargement' => 'https://jeux.local/fortnite',
            'type_id' => 18, // Multijoueur
        ],
        [
            'titre' => 'Minecraft',
            'description' => 'Un jeu bac à sable de construction et d’aventure en blocs, en solo ou multijoueur.',
            'dateSortie' => '18 nov. 2011',
            'url_telechargement' => 'https://jeux.local/minecraft',
            'type_id' => 14, // Solo + Multi
        ],
        [
            'titre' => 'Cyberpunk 2077',
            'description' => 'Un RPG futuriste en monde ouvert dans la mégapole de Night City.',
            'dateSortie' => '10 déc. 2020',
            'url_telechargement' => 'https://jeux.local/cyberpunk2077',
            'type_id' => 23,
        ],
        [
            'titre' => 'Among Us',
            'description' => 'Un jeu de déduction sociale où vous devez découvrir l’imposteur.',
            'dateSortie' => '15 juin 2018',
            'url_telechargement' => 'https://jeux.local/among-us',
            'type_id' => 26,
        ],
        [
            'titre' => 'Call of Duty: Modern Warfare II',
            'description' => 'Un FPS nerveux avec campagnes solo et modes multijoueur.',
            'dateSortie' => '28 oct. 2022',
            'url_telechargement' => 'https://jeux.local/cod-mw2',
            'type_id' => 17,
        ],
        [
            'titre' => 'Valorant',
            'description' => 'Un jeu de tir tactique compétitif en 5v5.',
            'dateSortie' => '2 juin 2020',
            'url_telechargement' => 'https://jeux.local/valorant',
            'type_id' => 17,
        ],
        [
            'titre' => 'League of Legends',
            'description' => 'MOBA compétitif avec des champions variés et des mécaniques stratégiques.',
            'dateSortie' => '27 oct. 2009',
            'url_telechargement' => 'https://jeux.local/league-of-legends',
            'type_id' => 19,
        ],
        [
            'titre' => 'Red Dead Redemption 2',
            'description' => 'Un western en monde ouvert avec une narration incroyable et des graphismes spectaculaires.',
            'dateSortie' => '26 oct. 2018',
            'url_telechargement' => 'https://jeux.local/rdr2',
            'type_id' => 13,
        ],
        [
            'titre' => 'Overwatch 2',
            'description' => 'FPS en équipe avec des héros aux compétences uniques.',
            'dateSortie' => '4 oct. 2022',
            'url_telechargement' => 'https://jeux.local/overwatch2',
            'type_id' => 17,
        ],
        [
            'titre' => 'Hades',
            'description' => 'Un rogue-like d’action dans l’univers de la mythologie grecque.',
            'dateSortie' => '17 sept. 2020',
            'url_telechargement' => 'https://jeux.local/hades',
            'type_id' => 17,
        ],
        [
            'titre' => 'Stardew Valley',
            'description' => 'Un jeu de simulation agricole relaxant avec exploration, artisanat et relations.',
            'dateSortie' => '26 févr. 2016',
            'url_telechargement' => 'https://jeux.local/stardew',
            'type_id' => 24,
        ],

        [
            'titre' => 'Apex Legends',
            'description' => 'Battle royale futuriste avec des héros et un gameplay rapide.',
            'dateSortie' => '4 févr. 2019',
            'url_telechargement' => 'https://jeux.local/apex-legends',
            'type_id' => 18,
        ],
        [
            'titre' => 'Zelda: Breath of the Wild',
            'description' => 'Un jeu d’aventure en monde ouvert avec exploration libre et énigmes.',
            'dateSortie' => '3 mars 2017',
            'url_telechargement' => 'https://jeux.local/zelda-botw',
            'type_id' => 18,
        ],
    [
        'titre' => 'Rocket League',
        'description' => 'Du football avec des voitures dans un jeu fun et compétitif.',
        'dateSortie' => '7 juil. 2015',
        'url_telechargement' => 'https://jeux.local/rocket-league',
        'type_id' => 25,
    ],
      ]);
    }
}
