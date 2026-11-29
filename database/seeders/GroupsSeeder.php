<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Group;

/**
 * Class that seeds the Groups table. 
 */

class GroupsSeeder extends Seeder
{
    /**
     * Run the Groups Table seeds.
     */
    public function run(): void
    {   
        # Generates two manual, deterministic groups. 
        $group1 = new Group(); 
        $group1 -> group_name="Lego"; 

        $group1 -> save(); 

        $group2 = new Group(); 
        $group2 -> group_name="Metaswitch"; 

        $group2 -> save(); 

        # Generates 10 random groups using the Groups Factory.
        Group::factory()->count(10)->create(); 

    }
}
