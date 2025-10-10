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
        [
            'contenu' => 'Ce jeu est vraiment génial !',
            'usager_id' => 4, // Jean
            'jeu_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'contenu' => 'J’adore l’ambiance et le gameplay.',
            'usager_id' => 5, // Sophie
            'jeu_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
    }
}
