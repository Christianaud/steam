<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommentairesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('commentaires')->insert([
        // --- Jeu 1 ---
    [
        'contenu' => 'Ce jeu est vraiment génial !',
        'usager_id' => 4, // Jean
        'jeu_id' => 1,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Le gameplay est fluide et très agréable.',
        'usager_id' => 5,
         // Sophie
        'jeu_id' => 1,
        'satisfactionEtoile'=>4,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Les graphismes sont impressionnants pour un jeu indépendant.',
        'usager_id' => 6,
        'jeu_id' => 1,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
     [
        'contenu' => 'Ce jeu est vraiment génial !',
        'usager_id' => 10, // Jean
        'jeu_id' => 1,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Le gameplay est fluide et très agréable.',
        'usager_id' => 11,
         // Sophie
        'jeu_id' => 1,
        'satisfactionEtoile'=>4,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Les graphismes sont impressionnants pour un jeu indépendant.',
        'usager_id' => 12,
        'jeu_id' => 1,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // --- Jeu 2 ---
    [
        'contenu' => 'J’adore l’ambiance et le gameplay.',
        'usager_id' => 5,
        'jeu_id' => 2,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Quelques bugs mineurs, mais globalement très amusant.',
        'usager_id' => 7,
        'jeu_id' => 2,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'La bande sonore est incroyable, je la mets même en fond au travail !',
        'usager_id' => 8,
        'jeu_id' => 2,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    [
        'contenu' => 'La bande sonore est incroyable, je la mets même en fond au travail !',
        'usager_id' => 10,
        'jeu_id' => 2,
        'satisfactionEtoile'=>4,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // --- Jeu 3 ---
    [
        'contenu' => 'Très bon jeu de stratégie, bien équilibré.',
        'usager_id' => 9,
        'jeu_id' => 3,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Un peu difficile au début, mais on s’y fait vite.',
        'usager_id' => 4,
        'jeu_id' => 3,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    [
        'contenu' => 'Un peu difficile au début, mais on s’y fait vite.',
        'usager_id' => 5,
        'jeu_id' => 3,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Un peu difficile au début, mais on s’y fait vite.',
        'usager_id' => 11,
        'jeu_id' => 3,
        'satisfactionEtoile'=>4,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Un peu difficile au début, mais on s’y fait vite.',
        'usager_id' => 14,
        'jeu_id' => 3,
        'satisfactionEtoile'=>3,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    // --- Jeu 4 ---
    [
        'contenu' => 'Un excellent jeu multijoueur avec une belle communauté.',
        'usager_id' => 5,
        'jeu_id' => 4,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Je passe des heures dessus avec mes amis !',
        'usager_id' => 6,
        'jeu_id' => 4,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    [
        'contenu' => 'Je passe des heures dessus avec mes amis !',
        'usager_id' => 7,
        'jeu_id' => 4,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Je passe des heures dessus avec mes amis !',
        'usager_id' => 8,
        'jeu_id' => 4,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Je passe des heures dessus avec mes amis !',
        'usager_id' => 9,
        'jeu_id' => 4,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    // --- Jeu 5 ---
    [
        'contenu' => 'Scénario captivant du début à la fin.',
        'usager_id' => 7,
        'jeu_id' => 5,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Certains niveaux sont trop longs, mais ça reste un chef-d’œuvre.',
        'usager_id' => 8,
        'jeu_id' => 5,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    [
        'contenu' => 'Je passe des heures dessus avec mes amis !',
        'usager_id' => 11,
        'jeu_id' => 4,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Je passe des heures dessus avec mes amis !',
        'usager_id' => 1,
        'jeu_id' => 4,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Je passe des heures dessus avec mes amis !',
        'usager_id' => 3,
        'jeu_id' => 4,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // --- Jeu 6 ---
    [
        'contenu' => 'Très bon concept, à améliorer sur certains aspects.',
        'usager_id' => 9,
        'jeu_id' => 6,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'J’espère une suite, le potentiel est énorme.',
        'usager_id' => 10,
        'jeu_id' => 6,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    [
        'contenu' => 'Je passe des heures dessus avec mes amis !',
        'usager_id' => 1,
        'jeu_id' => 4,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Je passe des heures dessus avec mes amis !',
        'usager_id' => 3,
        'jeu_id' => 4,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Je passe des heures dessus avec mes amis !',
        'usager_id' => 5,
        'jeu_id' => 4,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    // --- Jeu 7 ---
    [
        'contenu' => 'Ambiance relaxante et graphismes magnifiques.',
        'usager_id' => 4,
        'jeu_id' => 7,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Je le recommande à tous ceux qui aiment les jeux calmes.',
        'usager_id' => 5,
        'jeu_id' => 7,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // --- Jeu 8 ---
    [
        'contenu' => 'Une aventure épique, j’ai adoré chaque minute !',
        'usager_id' => 6,
        'jeu_id' => 8,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Certains combats sont un peu trop longs, mais ça reste excellent.',
        'usager_id' => 7,
        'jeu_id' => 8,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // --- Jeu 9 ---
    [
        'contenu' => 'Très créatif, j’aimerais plus de contenu dans les prochaines mises à jour.',
        'usager_id' => 8,
        'jeu_id' => 9,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Bon jeu de réflexion, parfait pour se détendre.',
        'usager_id' => 9,
        'jeu_id' => 9,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // --- Jeu 10 ---
    [
        'contenu' => 'Mon jeu préféré cette année !',
        'usager_id' => 10,
        'jeu_id' => 10,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Très immersif et bien conçu. Bravo aux développeurs.',
        'usager_id' => 4,
        'jeu_id' => 10,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // --- Jeu 11 ---
    [
        'contenu' => 'Mon jeu préféré cette année !',
        'usager_id' => 10,
        'jeu_id' => 11,
        'satisfactionEtoile'=>3,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Très immersif et bien conçu. Bravo aux développeurs.',
        'usager_id' => 4,
        'jeu_id' => 11,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // --- Jeu 12 ---
    [
        'contenu' => 'Mon jeu préféré cette année !',
        'usager_id' => 1,
        'jeu_id' => 12,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Très immersif et bien conçu. Bravo aux développeurs.',
        'usager_id' => 4,
        'jeu_id' => 12,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // --- Jeu 13 ---
    [
        'contenu' => 'Mon jeu préféré cette année !',
        'usager_id' => 10,
        'jeu_id' => 13,
        'satisfactionEtoile'=>2,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Très immersif et bien conçu. Bravo aux développeurs.',
        'usager_id' => 5,
        'jeu_id' => 13,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // --- Jeu 14 ---
    [
        'contenu' => 'Mon jeu préféré cette année !',
        'usager_id' => 10,
        'jeu_id' => 14,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Très immersif et bien conçu. Bravo aux développeurs.',
        'usager_id' => 4,
        'jeu_id' => 14,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // --- Jeu 15 ---
    [
        'contenu' => 'Mon jeu préféré cette année !',
        'usager_id' => 10,
        'jeu_id' => 15,
        'satisfactionEtoile'=>4,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Très immersif et bien conçu. Bravo aux développeurs.',
        'usager_id' => 4,
        'jeu_id' => 15,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // --- Jeu 16 ---
    [
        'contenu' => 'Mon jeu préféré cette année !',
        'usager_id' => 10,
        'jeu_id' => 16,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'contenu' => 'Très immersif et bien conçu. Bravo aux développeurs.',
        'usager_id' => 4,
        'jeu_id' => 16,
        'satisfactionEtoile'=>5,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    ]);
    }
}
