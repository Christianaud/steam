<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('profs')->insert([
            [
                'nom' => 'Durand',
                'prenom' => 'Alice',
                'usager_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'Dave',
                'prenom' => 'Smith',
                'usager_id' => 2, // prof_dave
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'Marie',
                'prenom' => 'Dupont',
                'usager_id' => 3, // prof_marie
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
