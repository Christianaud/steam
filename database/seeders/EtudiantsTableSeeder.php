<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EtudiantsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('etudiants')->insert([
    [ // Groupe 1
        'nom' => 'Dupont',
        'prenom' => 'Jean',
        'groupe_id' => 1,
        'usager_id' => 21,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Martin',
        'prenom' => 'Sophie',
        'groupe_id' => null,
        'usager_id' => 22,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Nguyen',
        'prenom' => 'Thierry',
        'groupe_id' => 1,
        'usager_id' => 23,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Roy',
        'prenom' => 'Camille',
        'groupe_id' => 1,
        'usager_id' => 24,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Bernard',
        'prenom' => 'Lucas',
        'groupe_id' => 1,
        'usager_id' => 25,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Lambert',
        'prenom' => 'Emma',
        'groupe_id' => 1,
        'usager_id' => 26,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Rousseau',
        'prenom' => 'Hugo',
        'groupe_id' => 1,
        'usager_id' => 27,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // Groupe 2
    [
        'nom' => 'Gagnon',
        'prenom' => 'Émile',
        'groupe_id' => 2,
        'usager_id' => 28,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Tremblay',
        'prenom' => 'Lucie',
        'groupe_id' => 2,
        'usager_id' => 29,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Bouchard',
        'prenom' => 'Alexandre',
        'groupe_id' => 2,
        'usager_id' => 30,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Lefebvre',
        'prenom' => 'Chloé',
        'groupe_id' => 2,
        'usager_id' => 31,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Gauthier',
        'prenom' => 'Samuel',
        'groupe_id' => 2,
        'usager_id' => 32,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Caron',
        'prenom' => 'Léa',
        'groupe_id' => 2,
        'usager_id' => 33,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Bergeron',
        'prenom' => 'Antoine',
        'groupe_id' => 2,
        'usager_id' => 34,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // Groupe 3
    [
        'nom' => 'Fortin',
        'prenom' => 'Nathan',
        'groupe_id' => 3,
        'usager_id' => 35,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Pelletier',
        'prenom' => 'Mia',
        'groupe_id' => 3,
        'usager_id' => 36,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Girard',
        'prenom' => 'Julien',
        'groupe_id' => 3,
        'usager_id' => 37,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Moreau',
        'prenom' => 'Élodie',
        'groupe_id' => 3,
        'usager_id' => 38,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Mercier',
        'prenom' => 'Zoé',
        'groupe_id' => 3,
        'usager_id' => 39,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Lavoie',
        'prenom' => 'Félix',
        'groupe_id' => 3,
        'usager_id' => 40,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Poitras',
        'prenom' => 'Sarah',
        'groupe_id' => 3,
        'usager_id' => 41,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // Groupe 4
    [
        'nom' => 'Thibault',
        'prenom' => 'Maxime',
        'groupe_id' => 4,
        'usager_id' => 42,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Bélanger',
        'prenom' => 'Olivia',
        'groupe_id' => 4,
        'usager_id' => 43,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Dubé',
        'prenom' => 'William',
        'groupe_id' => 4,
        'usager_id' => 44,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Poirier',
        'prenom' => 'Charlotte',
        'groupe_id' => 4,
        'usager_id' => 45,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Arsenault',
        'prenom' => 'Benjamin',
        'groupe_id' => 4,
        'usager_id' => 46,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Cloutier',
        'prenom' => 'Jade',
        'groupe_id' => 4,
        'usager_id' => 47,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Beaulieu',
        'prenom' => 'Nicolas',
        'groupe_id' => 4,
        'usager_id' => 48,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // Groupe 5
    [
        'nom' => 'Desjardins',
        'prenom' => 'Élizabeth',
        'groupe_id' => 5,
        'usager_id' => 49,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Côté',
        'prenom' => 'Gabriel',
        'groupe_id' => 5,
        'usager_id' => 50,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Michaud',
        'prenom' => 'Alice',
        'groupe_id' => 5,
        'usager_id' => 51,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Gagné',
        'prenom' => 'Raphaël',
        'groupe_id' => 5,
        'usager_id' => 52,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Ouellet',
        'prenom' => 'Maëlle',
        'groupe_id' => 5,
        'usager_id' => 53,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Paquette',
        'prenom' => 'Louis',
        'groupe_id' => 5,
        'usager_id' => 54,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'St-Pierre',
        'prenom' => 'Rosalie',
        'groupe_id' => 5,
        'usager_id' => 55,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // Groupe 6
    [
        'nom' => 'Lévesque',
        'prenom' => 'Adam',
        'groupe_id' => 6,
        'usager_id' => 56,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Blanchette',
        'prenom' => 'Inès',
        'groupe_id' => 6,
        'usager_id' => 57,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Boudreau',
        'prenom' => 'Noah',
        'groupe_id' => 6,
        'usager_id' => 58,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Guérin',
        'prenom' => 'Lilou',
        'groupe_id' => 6,
        'usager_id' => 59,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Morin',
        'prenom' => 'Jacob',
        'groupe_id' => 6,
        'usager_id' => 60,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Langlois',
        'prenom' => 'Eva',
        'groupe_id' => 6,
        'usager_id' => 61,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Benoît',
        'prenom' => 'Mathis',
        'groupe_id' => 6,
        'usager_id' => 62,
        'created_at' => now(),
        'updated_at' => now(),
    ],

    // Étudiants sans groupe
    [
        'nom' => 'Caron',
        'prenom' => 'Isabelle',
        'groupe_id' => null,
        'usager_id' => 63,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nom' => 'Lavoie',
        'prenom' => 'Olivier',
        'groupe_id' => null,
        'usager_id' => 64,
        'created_at' => now(),
        'updated_at' => now(),
    ],
]);

    }
}
