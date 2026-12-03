<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Database\Factories\CommentFactory; 
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * Comment Model 
 * 
 * Represents a user-created comment for a particular post. 
 * 
 * @property int $comment_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\Post $post
 * @property-read \App\Models\User $user
 */
class Comment extends Model
{
    use HasFactory; 

    /**
     * Gets the post that this comment is attributed too. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo;
     */

    protected $fillable = [
        'user_id',
        'post_id',
        'content',
    ];
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class); 
    }

    /**
     * Gets the user that wrote this comment.
     * 
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo; 
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class); 
    }

    /**
     * Gets the notificationID associated with this comment. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\MorphOne;
     */
    public function likesOrComments(): MorphOne
    {
        return $this->morphOne(Notification::class, 'like_or_comments'); 
    }
}
