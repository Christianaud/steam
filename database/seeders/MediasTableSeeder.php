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
            'image4' => 'image/pageAcceuilImage/eafc-26-6.jpg',
            'image5' => 'image/pageAcceuilImage/eafc-5.jpg',
            'demoVideo'=>'https://www.youtube.com/embed/TSi0iJYSQ24',
            'logoJeu'=>'image/pageAcceuilImage/logoEAFC.jpg',
        ],
        [
            'jeu_id' => 2,
            'imagePrincipal' => 'image/pageAcceuilImage/gta.webp',
            'image1' => 'image/pageAcceuilImage/gta-1.webp',
            'image2' =>'image/pageAcceuilImage/gta-2.jpg',
            'image3' => 'image/pageAcceuilImage/gta-3.jpg',
            'image4' => 'image/pageAcceuilImage/gta-4.png',
            'image5' => 'image/pageAcceuilImage/gta-5.jpg',
            'demoVideo'=>'https://www.youtube.com/embed/QkkoHAzjnUs',
            'logoJeu'=>'image/pageAcceuilImage/logo-gta.jpg',
        ],
        [
            'jeu_id' => 3,
            'imagePrincipal' => 'image/pageAcceuilImage/formule.webp',
            'image1' => 'image/pageAcceuilImage/f1-1.jpg',
            'image2' =>'image/pageAcceuilImage/f1-2.png',
            'image3' => 'image/pageAcceuilImage/f1-3.webp',
            'image4' => 'image/pageAcceuilImage/f1-4.jpg',
            'image5'=> 'image/pageAcceuilImage/ff-5.png',
            'demoVideo'=>"https://www.youtube.com/embed/u5rWBgBjDsc",
            'logoJeu'=>'image/pageAcceuilImage/logoF1.jpg',
        ],

         [
            'jeu_id' => 4,
            'imagePrincipal' => 'image/pageAcceuilImage/witcherP.webp',
            'image1' => 'image/pageAcceuilImage/witcher1.jpg',
            'image2' =>'image/pageAcceuilImage/witcher2.jpg',
            'image3' => 'image/pageAcceuilImage/witcher3.jpg',
            'image4' => 'image/pageAcceuilImage/witcher4.jpg',
            'image5'=> 'image/pageAcceuilImage/witcher5.jpg',
            'demoVideo'=>"https://www.youtube.com/embed/XHrskkHf958",
            'logoJeu'=>'image/pageAcceuilImage/witcherLogo.jpg',
        ],
        [
            'jeu_id'=> 5,
            'imagePrincipal' => 'image/pageAcceuilImage/fortniteP.webp',
            'image1' => 'image/pageAcceuilImage/fornite1.png',
            'image2' =>'image/pageAcceuilImage/fortnite2.jpg',
            'image3' => 'image/pageAcceuilImage/fortnite3.jpg',
            'image4' => 'image/pageAcceuilImage/fortnite4.jpg',
            'image5'=> 'image/pageAcceuilImage/Fortnite5.jpg',
            'demoVideo'=>"https://www.youtube.com/embed/WJW-bzXZM8M",
            'logoJeu'=>'image/pageAcceuilImage/logoFortnite.webp',
        ],

        [
            'jeu_id'=> 6,
            'imagePrincipal' => 'image/pageAcceuilImage/minecraftP.webp',
            'image1' => 'image/pageAcceuilImage/minecraft.webp',
            'image2' =>'image/pageAcceuilImage/minecraft2.jpg',
            'image3' => 'image/pageAcceuilImage/minecraft3.avif',
            'image4' => 'image/pageAcceuilImage/minecraft4.avif',
            'image5'=> 'image/pageAcceuilImage/minecraft5.jpg',
            'demoVideo'=>"https://www.youtube.com/embed/MmB9b5njVbA",
            'logoJeu'=>'image/pageAcceuilImage/minecraftLogo.webp',
        ],

        [
            'jeu_id'=> 7,
            'imagePrincipal' => 'image/pageAcceuilImage/cyberPunkP.webp',
            'image1' => 'image/pageAcceuilImage/cyberPunk1.jpg',
            'image2' =>'image/pageAcceuilImage/cyberPunk2.jpg',
            'image3' => 'image/pageAcceuilImage/cyberPunk3.webp',
            'image4' => 'image/pageAcceuilImage/cyberPunk4.jpg',
            'image5'=> 'image/pageAcceuilImage/cyberPunk5.webp',
            'demoVideo'=>"https://www.youtube.com/embed/LembwKDo1Dk" ,
            'logoJeu'=>'image/pageAcceuilImage/cyberPunkLogo.jpg',
        ],

        [
            'jeu_id'=> 8,
            'imagePrincipal' => 'image/pageAcceuilImage/amongusP.jpg',
            'image1' => 'image/pageAcceuilImage/amongus.webp',
            'image2' =>'image/pageAcceuilImage/amongus2.jpg',
            'image3' => 'image/pageAcceuilImage/amongus3.jpg',
            'image4' => 'image/pageAcceuilImage/amongus4.jpg',
            'image5'=> 'image/pageAcceuilImage/amongus5.webp',
            'demoVideo'=>"https://www.youtube.com/embed/9pyYq9lpjls" ,
            'logoJeu'=>'image/pageAcceuilImage/amongusLogo.jpg',
        ],

        [
            'jeu_id'=> 9,
            'imagePrincipal' => 'image/pageAcceuilImage/codP.jpg',
            'image1' => 'image/pageAcceuilImage/cod.jpg',
            'image2' =>'image/pageAcceuilImage/cod1.jpg',
            'image3' => 'image/pageAcceuilImage/cod3.jpg',
            'image4' => 'image/pageAcceuilImage/cod4.jpg',
            'image5'=> 'image/pageAcceuilImage/cod5.jpg',
            'demoVideo'=>"https://www.youtube.com/embed/ztjfwecrY8E",
            'logoJeu'=>'image/pageAcceuilImage/codLogo.webp',
        ],
        [
            'jeu_id'=> 10,
            'imagePrincipal' => 'image/pageAcceuilImage/valorantP.webp',
            'image1' => 'image/pageAcceuilImage/valorant1.jpg',
            'image2' =>'image/pageAcceuilImage/valorant2.webp',
            'image3' => 'image/pageAcceuilImage/valorant3.webp',
            'image4' => 'image/pageAcceuilImage/valorant4.jpg',
            'image5'=> 'image/pageAcceuilImage/valorant5.avif',
            'demoVideo'=>"https://www.youtube.com/embed/e_E9W2vsRbQ",
            'logoJeu'=>'image/pageAcceuilImage/valorantLogo.jpg',
        ],

        [
            'jeu_id'=> 11,
            'imagePrincipal' => 'image/pageAcceuilImage/lolP.avif',
            'image1' => 'image/pageAcceuilImage/lol1.jpg',
            'image2' =>'image/pageAcceuilImage/lol2.jpg',
            'image3' => 'image/pageAcceuilImage/lol3.jpg',
            'image4' => 'image/pageAcceuilImage/lol4.jpg',
            'image5'=> 'image/pageAcceuilImage/lol5.jpg',
            'demoVideo'=>"https://www.youtube.com/embed/I76wvt0aEE4", 
            'logoJeu'=>'image/pageAcceuilImage/logolol.jpg',
        ],

        [
            'jeu_id'=> 12,
            'imagePrincipal' => 'image/pageAcceuilImage/redP.webp',
            'image1' => 'image/pageAcceuilImage/red1.png',
            'image2' =>'image/pageAcceuilImage/red2.jpg',
            'image3' => 'image/pageAcceuilImage/red3.jpg',
            'image4' => 'image/pageAcceuilImage/red4.jpg',
            'image5'=> 'image/pageAcceuilImage/red5.jpg',
            'demoVideo'=>"https://www.youtube.com/embed/gmA6MrX81z4", 
            'logoJeu'=>'image/pageAcceuilImage/logored.jpg',
        ],

        [
            'jeu_id'=> 13,
            'imagePrincipal' => 'image/pageAcceuilImage/overP.jpg',
            'image1' => 'image/pageAcceuilImage/over1.png',
            'image2' =>'image/pageAcceuilImage/over2.png',
            'image3' => 'image/pageAcceuilImage/over3.png',
            'image4' => 'image/pageAcceuilImage/over4.jpg',
            'image5'=> 'image/pageAcceuilImage/over5.webp',
            'demoVideo'=>"https://www.youtube.com/embed/pyS3vmnWTyU", 
            'logoJeu'=>'image/pageAcceuilImage/overLogo.jpg',
        ],

        [
            'jeu_id'=> 14,
            'imagePrincipal' => 'image/pageAcceuilImage/apexP.jpg',
            'image1' => 'image/pageAcceuilImage/apex1.jpg',
            'image2' =>'image/pageAcceuilImage/apex2.avif',
            'image3' => 'image/pageAcceuilImage/apex3.webp',
            'image4' => 'image/pageAcceuilImage/apex4.jpg',
            'image5'=> 'image/pageAcceuilImage/apex6.jpg',
            'demoVideo'=>"https://www.youtube.com/embed/vumJiWdxQSs", 
            'logoJeu'=>'image/pageAcceuilImage/logoZelda.jpg',
        ],

        [
            'jeu_id'=> 15,
            'imagePrincipal' => 'image/pageAcceuilImage/zeldaP.avif',
            'image1' => 'image/pageAcceuilImage/zelda1.webp',
            'image2' =>'image/pageAcceuilImage/zelda2.jpg',
            'image3' => 'image/pageAcceuilImage/zelda3.gif',
            'image4' => 'image/pageAcceuilImage/zelda4.jpg',
            'image5'=> 'image/pageAcceuilImage/zelda5.jpg',
            'demoVideo'=>"https://www.youtube.com/embed/vumJiWdxQSs", 
            'logoJeu'=>'image/pageAcceuilImage/logoZelda.jpg',
        ],

        [
            'jeu_id'=> 16,
            'imagePrincipal' => 'image/pageAcceuilImage/rocketP.webp',
            'image1' => 'image/pageAcceuilImage/rocket1.avif',
            'image2' =>'image/pageAcceuilImage/rocket2.jpg',
            'image3' => 'image/pageAcceuilImage/rocket3.jpg',
            'image4' => 'image/pageAcceuilImage/rocket4.jpg',
            'image5'=> 'image/pageAcceuilImage/rocket5.jpg',
            'demoVideo'=>"https://www.youtube.com/embed/SgSX3gOrj60", 
            'logoJeu'=>'image/pageAcceuilImage/rocketLogo.wepb',
        ]
    ]);
    }
}
