<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call([
        UsagersTableSeeder::class,
        ProfsTableSeeder::class,
        GroupesTableSeeder::class,
        EtudiantsTableSeeder::class,
        TypesTableSeeder::class,
        CategoriesTableSeeder::class,
        JeuxTableSeeder::class, 
        CategoriesJeuxTableSeeder::class,
        JeuxProfsTableSeeder::class,
        JeuxEtudiantsTableSeeder::class,
        MediasTableSeeder::class,
        CommentairesTableSeeder::class, 
        NotesTableSeeder::class,
    ]);
    }
}
