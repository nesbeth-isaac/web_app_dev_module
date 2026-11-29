<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\GroupAccessLevel;

/**
 * Class that seeds the GroupAccessLevel table. 
 */

class GroupAccessLevelsSeeder extends Seeder
{
    /**
     * Run the GroupAccessLevel table seeds.
     */
    public function run(): void
    {   
        # Manually defines two levels of access in a group: owner and follower. 
        $role1 = new GroupAccessLevel(); 
        $role1 -> access_level="owner"; 

        $role1 -> save(); 

        $role2 = new GroupAccessLevel(); 
        $role2 -> access_level="follower"; 

        $role2 -> save(); 
    }
}
