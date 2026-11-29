<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User; 
use App\Models\UserBio; 

/**
 * Class responsible for seeding the UserBios table.
 */
class UserBiosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        # Counts the number of generated users. 
        $count = User::count();

        # Generates a UserBio for each user using the UserBio factory.
        UserBio::factory()->count($count)->create(); 
    }
}
