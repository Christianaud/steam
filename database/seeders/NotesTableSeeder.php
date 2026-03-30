<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('notes')->insert([
            [
                'prof_id' => 1, // Dave
                'jeu_id' => 1,
                'note' => 98,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prof_id' => 2, // Dupont
                'jeu_id' => 2,
                'note' => 95,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'prof_id' => 3, // 
                'jeu_id' => 3,
                'note' => 90,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'prof_id' => 3, // 
                'jeu_id' => 4,
                'note' => 90,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'prof_id' => 4, // Sophie
                'jeu_id' => 5,
                'note' => 95,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'prof_id' => 1, // Jean
                'jeu_id' => 6,
                'note' => 75,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prof_id' => 2, // Sophie
                'jeu_id' => 7,
                'note' => 80,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'prof_id' => 3, // Jean
                'jeu_id' => 8,
                'note' => 85,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prof_id' => 4, // Sophie
                'jeu_id' => 9,
                'note' => 94,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'prof_id' => 5, // Jean
                'jeu_id' => 10,
                'note' => 95,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prof_id' => 1, // Sophie
                'jeu_id' => 11,
                'note' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'prof_id' => 4, // Jean
                'jeu_id' => 12,
                'note' => 85,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prof_id' => 5, // Sophie
                'jeu_id' => 13,
                'note' => 84,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'prof_id' => 2, // Jean
                'jeu_id' => 14,
                'note' => 85,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prof_id' => 5, // Sophie
                'jeu_id' => 15,
                'note' => 84,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'prof_id' => 4, // Jean
                'jeu_id' => 16,
                'note' => 95,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
