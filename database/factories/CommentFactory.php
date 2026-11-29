<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\GroupUser;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 * 
 * This factory handles the generation of fake comment data to support system testing activities. 
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     * 
     * Generates user_id linked to previously defined users in established groups. 
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {   
        # All group users with an access level of 2 (meaning subscribers) are selected with the data shuffled to ensure that ]
        # all possible ones are selected. 
        $groupUser = GroupUser::where('group_access_level_id', '2')
        -> inRandomOrder()
        -> first(); 
        
        return [
            'user_id' =>$groupUser-> user_id, 
            'content' => fake() -> sentence($nbWords = 6, $variableNbWords = true),
        ]; 
    }
}
