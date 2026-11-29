<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Post;
use App\Models\Comment;
use App\Models\GroupUser;
use App\Models\Notification; 
use App\Models\Like;

/**
 * Class that is responsible for seeding the Post table. 
 */

class PostsSeeder extends Seeder
{
    /**
     * Run the database seeds for Posts. 
     */
    public function run(): void
    {   
        # Counts the number of group/ user combinations where the access level is an Owner of a Group. 
        $count = GroupUser::where('group_access_level_id', '1')->count();

        # For each Owner (User) and Group pair, a Post is generated alongside three comments and three likes. 
        # Generates a corresponding notification for each comment and like in the notifications table. 
        Post::factory()
        -> has(Comment::factory()->count(3) -> hasLikesOrComments())
        -> has(Like::factory() -> count(3) -> hasLikesOrComments())
        ->count($count)->create(); 
    }
}
