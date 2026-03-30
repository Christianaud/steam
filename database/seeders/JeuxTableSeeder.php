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
            'description' => 'The Club is Yours in EA SPORTS FC™ 26. Play your way with an overhauled gameplay experience powered by community feedback, Manager Live Challenges that bring fresh storylines to the new season, and Archetypes inspired by greats of the game.',
            'dateSortie' => '2025-09-26',
            'url_telechargement' => 'https://www.ea.com/games/ea-sports-fc/fc-26',
            'type_id' => 16, // Multijoueur
            'groupe_id' => 1,
        ],
        [
            'titre' => 'GTA 5',
            'description' => "When a young street hustler, a retired bank robber, and a terrifying psychopath find themselves entangled with some of the most frightening and deranged elements of the criminal underworld, the U.S. government, and the entertainment industry, they must pull off a series of dangerous heists to survive in a ruthless city in which they can trust nobody — least of all each other.",
            'dateSortie' => '2013-09-17',
            'url_telechargement' => 'https://www.rockstargames.com/gta-v',
            'type_id' => 5, // Solo
            'groupe_id' => 1,
        ],
        [
            'titre' => 'F1 24',
            'description' => "F1 24 est un jeu de course automobile développé par Codemasters et édité par EA Sports. Il propose une expérience réaliste du championnat du monde de Formule 1, avec tous les pilotes, équipes et circuits officiels de la saison 2024. Le jeu met l’accent sur la simulation, la stratégie de course et le réalisme des véhicules.",
            'dateSortie' => '2024-05-31',
            'url_telechargement' => 'https://www.ea.com/fr/games/f1/f1-24',
            'type_id' => 15, // Sport
            'groupe_id' => 2,
        ],
        [
            'titre' => 'The Witcher 3: Wild Hunt',
            'description' => 'Un RPG narratif en monde ouvert avec des combats épiques et une histoire immersive.',
            'dateSortie' => '2015-05-19',
            'url_telechargement' => 'https://www.thewitcher.com/us/fr',
            'type_id' => 1, // Solo
            'groupe_id' => 3,
        ],
        [
            'titre' => 'Fortnite',
            'description' => 'Un jeu battle royale multijoueur avec des mécaniques de construction uniques.',
            'dateSortie' => '2017-07-25',
            'url_telechargement' => 'https://www.fortnite.com/download?lang=fr',
            'type_id' => 21, // Multijoueur
            'groupe_id' => 3,
        ],
        [
            'titre' => 'Minecraft',
            'description' => 'Un jeu bac à sable de construction et d’aventure en blocs, en solo ou multijoueur.',
            'dateSortie' => '2011-11-18',
            'url_telechargement' => 'https://www.minecraft.net/fr-fr/choose-your-game',
            'type_id' => 26, // Solo + Multi
            'groupe_id' => 3,
        ],
        [
            'titre' => 'Cyberpunk 2077',
            'description' => 'Un RPG futuriste en monde ouvert dans la mégapole de Night City.',
            'dateSortie' => '2020-12-10',
            'url_telechargement' => 'https://www.cyberpunk.net/fr/fr/',
            'type_id' => 1,
            'groupe_id' => 1,
        ],
        [
            'titre' => 'Among Us',
            'description' => 'Un jeu de déduction sociale où vous devez découvrir l’imposteur.',
            'dateSortie' => '2018-06-15',
            'url_telechargement' => 'https://www.xbox.com/fr-CA/games/store/among-us/9ng07qjnk38j?ocid=storeforweb',
            'type_id' => 3,
            'groupe_id' => 4,
        ],
        [
            'titre' => 'Call of Duty: Modern Warfare II',
            'description' => 'Un FPS nerveux avec campagnes solo et modes multijoueur.',
            'dateSortie' => '2022-10-28',
            'url_telechargement' => 'https://www.callofduty.com/store/games/modernwarfare2',
            'type_id' => 8,
            'groupe_id' => 4,
        ],
        [
            'titre' => 'Valorant',
            'description' => 'Un jeu de tir tactique compétitif en 5v5.',
            'dateSortie' => '2020-06-02',
            'url_telechargement' => 'https://playvalorant.com/en-us/',
            'type_id' => 8,
            'groupe_id' => 4,
        ],
        [
            'titre' => 'League of Legends',
            'description' => 'MOBA compétitif avec des champions variés et des mécaniques stratégiques.',
            'dateSortie' => '2009-10-07',
            'url_telechargement' => 'https://www.leagueoflegends.com/fr-fr/',
            'type_id' => 21,
            'groupe_id' => 5,
        ],
        [
            'titre' => 'Red Dead Redemption 2',
            'description' => 'Un western en monde ouvert avec une narration incroyable et des graphismes spectaculaires.',
            'dateSortie' => '2018-10-26',
            'url_telechargement' => 'https://www.rockstargames.com/reddeadredemption2/pc',
            'type_id' => 5,
            'groupe_id' => 5,
        ],
        [
            'titre' => 'Overwatch 2',
            'description' => 'FPS en équipe avec des héros aux compétences uniques.',
            'dateSortie' => '2022-10-04',
            'url_telechargement' => 'https://overwatch.blizzard.com/fr-fr/',
            'type_id' => 8,
            'groupe_id' => 1,
        ],

        [
            'titre' => 'Apex Legends',
            'description' => 'Battle royale futuriste avec des héros et un gameplay rapide.',
            'dateSortie' => '2019-02-04',
            'url_telechargement' => 'https://www.ea.com/fr/games/apex-legends/apex-legends',
            'type_id' => 19,
            'groupe_id' => 1,
        ],
        [
            'titre' => 'Zelda: Breath of the Wild',
            'description' => 'Un jeu d’aventure en monde ouvert avec exploration libre et énigmes.',
            'dateSortie' => '2017-03-03',
            'url_telechargement' => 'https://www.nintendo.com/fr-fr/Rechercher/Rechercher-299117.html?f=147394-87-126555',
            'type_id' => 6,
            'groupe_id' => 1,
        ],
        [
            'titre' => 'Rocket League',
            'description' => 'Du football avec des voitures dans un jeu fun et compétitif.',
            'dateSortie' => '2015-07-07',
            'url_telechargement' => 'https://store.epicgames.com/fr/p/rocket-league',
            'type_id' => 16,
            'groupe_id' => 1,
        ],
        ]);
    }
}
