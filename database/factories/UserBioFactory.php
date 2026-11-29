<?php

namespace Database\Factories;

use App\Models\UserBio;
use App\Models\User; 
use Illuminate\Database\Eloquent\Factories\Factory;


/**
 * @extends Factory<UserBio>
 * 
 * This factory handles the generation of fake bio data to support system testing activities. 

 */
class UserBioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        # Counts the total number of users. 
        $count = User::count();

        # Returns a randomly generated bio for a randomly allocated user. 
        return [
            'bio' => fake() -> unique() -> sentence($nbWords = 4, $variableNbWords = true), 
            'user_id' => fake() -> unique() -> numberBetween(1, $count), 
        ];
    }
}
