<?php

# NOT NEEDED
namespace Database\Factories;

use App\Models\GroupUser;
use App\Models\User;
use App\Models\Group;

use App\Models\GroupAccessLevel;



use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GroupUser>
 * 
 * This factory handles the generation of fake group/user data to support system testing activities by linking 
 * it to existing users and groups generated previously.  
 */
class GroupUserFactory extends Factory
{
    /**
     * Define the model's default state.
     * 
     * Links data for the pivot table from existing users and groups. 
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {   
        # Counts the total number of users in the database. 
        $totalUsers = User::count();
        
        # Counts the total number of groups in the database
        $totalGroup = Group::count();
        $totalGroupAccessLevel = GroupAccessLevel::count();
        
        return [
            'group_id' => fake() -> unique(true) -> numberBetween(1, $totalGroup), 
            'user_id' => fake() -> unique(true) -> numberBetween(1, $totalUsers), 
            'group_access_level_id' => fake() -> numberBetween(1, $totalGroupAccessLevel), 
            
        ];
    }
}
