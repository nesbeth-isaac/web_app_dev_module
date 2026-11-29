<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Class that seeds the database. 
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database in the following order:
     * 1. Seeds System Roles
     * 2. Seed Group Acess Levels
     * 3. Seed Groups
     * 4. Seed Users
     * 5. Seed User Bios 
     * 6. Seed Posts (including comments, likes and notifications)
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call(SystemRolesSeeder::class);

        $this->call(GroupAccessLevelsSeeder::class);

        $this->call(GroupsSeeder::class);
        $this->call(UsersSeeder::class); 

        $this->call(UserBiosSeeder::class);

        $this->call(PostsSeeder::class);

        



    }
}
