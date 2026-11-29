<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\GroupUser;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 * 
 * This factory handles the generation of fake post data to support system testing activities. 

 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        # Selects users in groups where they are a 'publisher' (ID LEVEL 1)
        $groupUser = GroupUser::where('group_access_level_id', '1')
        -> inRandomOrder()
        -> first(); 

        # Returns user_id, group_id from the selected users and generates a fake sentence as the post. 
        return [
            
            'user_id' =>$groupUser-> user_id, 
            'group_id' => $groupUser -> group_id, 
            'content' => fake() -> sentence($nbWords = 100, $variableNbWords = true),
            'title' => fake() -> sentence($nbWords = 6, $variableNbWords = true)
        ];
    }
}
