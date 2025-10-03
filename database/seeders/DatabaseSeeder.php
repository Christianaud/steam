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

        $this->call(UsersTableSeeder::class);
        $this->call(CommentairesTableSeeder::class);
        $this->call(GroupsTableSeeder::class);
        $this->call(ProfsTableSeeder::class);
        $this->call(JeuxTableSeeder::class);
        $this->call(JeuxProfsTableSeeder::class);
        $this->call(JeuxStudentsTableSeeder::class);
        $this->call(NotesTableSeeder::class);
        $this->call(StudentsTableSeeder::class);
    }
}
