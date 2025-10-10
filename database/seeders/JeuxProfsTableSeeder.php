<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JeuxProfsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jeux_profs')->insert([
            [
                'jeu_id' => 1,
                'prof_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jeu_id' => 2,
                'prof_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
