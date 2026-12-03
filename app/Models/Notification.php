<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

use Database\Factories\NotificationFactory; 
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Notification Model
 * 
 * Represents a notification from either a comment or like. 
 * 
 * POLYMOPRHIC TABLE
 * 
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property boolean $received
 * 
 */

class Notification extends Model
{
    use HasFactory; 

    protected $fillable = ['received', 'like_or_comments_id', 'like_or_comments_type'];

    /**
     * Method that gets a like or comment data associated with a notification. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function likesOrComments(): MorphTo
    {
        return $this->morphTo('like_or_comments');
    }
}
