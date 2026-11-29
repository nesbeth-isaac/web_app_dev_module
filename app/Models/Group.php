<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Database\Factories\GroupFactory; 

/**
 * Group Model
 * 
 * Represents a Group's details. 
 * 
 * @property int $id 
 * @property string $group_name
 * @property \Illuminate\Support\Carbon|null $created_at 
 * @property \Illuminate\Support\Carbon|null $updated_at 
 * 
 * @property-read App\Models\Post $posts
 * @property-read App\Models\User $users
 * @property-read App\Models\GroupUser $groupUsers
 * 
 */

class Group extends Model
{   
    use HasFactory; 

    

    /**
     * Method that gets all the posts attributed with this group. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */

    protected $fillable = [
        'group_name',
        'description',
        'group_access_level_id'
        
    ];
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class); 
    }
    
    /**
     * Method that gets all users that belongs to this group. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class); 
    }

    /**
     * Method that gets all the group-user combinations associated with the group. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function groupUsers(): HasMany
    {
        return $this->hasMany(GroupUser::class);
    }

}
