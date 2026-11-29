<?php

namespace Database\Factories;

use App\Models\Like;
use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\Comment;
use App\Models\GroupUser;

/**
 * @extends Factory<Like>
 * 
 * This factory handles the generation of fake likes data to support system testing activities. 
 */
class LikeFactory extends Factory
{
    /**
     * Define the model's default state.
     * 
     * Generates likes for posts.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
       
        #Gets all sets of groups and users where they are subscribers. 
        $groupUser = GroupUser::where('group_access_level_id', '2')
        -> inRandomOrder()
        -> first(); 

        # Generates user_id linked to previously defined users in established groups. 
        return [
            'user_id' =>$groupUser-> user_id, 
        ];
    }
}
