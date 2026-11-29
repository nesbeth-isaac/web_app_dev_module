<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Database\Factories\PostFactory; 
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Post Model
 * 
 * Model that represents a Post. 
 * 
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $user_id
 * @property int $group_id
 * 
 * @property-read App\Models\User $user
 * @property-read App\Models\Group $group
 * @property-read App\Models\Like $likes
 * @property-read APp\Models\Comment $comments
 */

class Post extends Model
{
    use HasFactory; 

    /**
     * Gets the user who published the post. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class); 
    }

    /**
     * Gets the group that the post was published too. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class); 
    }

    /**
     * Gets the likes attributed to the post. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function likes(): HasMany
    {
        return $this->hasMany(Like::class); 
    }

    /**
     * Gets the comments attributed to the post. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
     public function comments(): HasMany
    {
        return $this->hasMany(Comment::class); 
    }
}


