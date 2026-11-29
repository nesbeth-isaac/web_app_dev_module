<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Database\Factories\UserBioFactory;

/**
 * UserBio Model
 * 
 * Represents the Bio of a User
 * @property int $id
 * @property string $bio
 * @property int $user_id
 */
class UserBio extends Model
{
    use HasFactory; 
    
    /**
     * Gets the user associated with a bi0
     * 
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class); 
    }
}
