<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MediasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('medias')->insert([
        [
            'jeu_id' => 1,
            'imagePrincipal' => 'image/pageAcceuilImage/eafc26-1.webp',
            'image1' => 'image/pageAcceuilImage/eafc26-2.webp',
            'image2' =>'image/pageAcceuilImage/eafc26-3.webp',
            'image3' => 'image/pageAcceuilImage/eafc26-4.webp',
            'image4' => 'image/pageAcceuilImage/eafc.webp',
            'demoVideo'=>'<iframe width="560" height="315" src="https://www.youtube.com/embed/TSi0iJYSQ24?si=61YIRoQE3Wp_xZ-7" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>',
            'logoJeu'=>'image/pageAcceuilImage/logo-eafc226',
        ],
        [
            'jeu_id' => 2,
            'imagePrincipal' => 'image/pageAcceuilImage/gta.webp',
            'image1' => 'image/pageAcceuilImage/gta-1.webp',
            'image2' =>'image/pageAcceuilImage/gta-2.jpg',
            'image3' => 'image/pageAcceuilImage/gta-3.jpg',
            'image4' => 'image/pageAcceuilImage/gta-4.jpg',
            'demoVideo'=>'<iframe width="560" height="315" src="https://www.youtube.com/embed/QkkoHAzjnUs?si=kK2FC8fh7_9apomy" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>',
            'logoJeu'=>'image/pageAcceuilImage/logo-gta.jpg',
        ],
        [
            'jeu_id' => 3,
            'imagePrincipal' => 'image/pageAcceuilImage/formule.webp',
            'image1' => 'image/pageAcceuilImage/ff-1.webp',
            'image2' =>'image/pageAcceuilImage/ff-2.webp',
            'image3' => 'image/pageAcceuilImage/ff-3.jpg',
            'image4' => 'image/pageAcceuilImage/ff-4.webp',
            'demoVideo'=>'<iframe width="560" height="315" src="https://www.youtube.com/embed/NnyCWsA6KSI?si=3zKmFZoQpYS55h2h" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>',
            'logoJeu'=>'image/pageAcceuilImage/logo-ff',
        ],
    ]);
    }
}
