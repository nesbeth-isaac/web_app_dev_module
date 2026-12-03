<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Database\Factories\LikeFactory; 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphOne;


/**
 * Like Model
 * 
 * Represents when a user likes a particular post. 
 * 
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property int $post_id
 * @property int $user_id
 * 
 * @property-read App\Models\Post $post 
 * @property-read App\Models\Post $user
 * 
 */
class Like extends Model
{
    use HasFactory; 

    protected $fillable = [
        'user_id',
        'post_id',
    ];

    /**
     * Gets the post associated with a like. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class); 
    }

    /**
     * Gets the user who liked the post. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class); 
    }

    /**
     * Gets the notification associated with a like. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\MorphOne
     */
    public function likesOrComments(): MorphOne
    {
        return $this->morphOne(Notification::class, 'like_or_comments'); 
    }
}
