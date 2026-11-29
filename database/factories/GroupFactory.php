<?php

namespace Database\Factories;

use App\Models\Group;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Group>
 * 
 * This factory handles the generation of fake Group data to support system testing activities. 
 */
class GroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {   
        #Generates and returns fake company names as the group name. 
        return [
            'group_name' => fake() -> company() 
        ];
    }
}
