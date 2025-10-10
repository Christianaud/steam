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
                'usager_id' => 4, // Jean
                'jeu_id' => 1,
                'note' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'usager_id' => 5, // Sophie
                'jeu_id' => 2,
                'note' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
