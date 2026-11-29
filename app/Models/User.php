<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne; 

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]

/**
 * User Model
 * 
 * Represents a User in the system who can post, comment like etc. 
 * 
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string $password
 * @property string $username
 * @property id $system_role_id
 * 
 * @property-read App\Models\SystemRole $systemRole
 * @property-read App\Models\UserBio $bio
 * @property-read App\Models\Post $posts
 * @property-read App\Models\Like $likes
 * @property-read App\Models\Group $groups
 * @property-read App\Models\Comment $comments
 */

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
    'name',
    'username', 
    'email',
    'password',
    'system_role_id',
];

protected $attributes = [
    'system_role_id' => 1, 
];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Gets the system role associated with the user. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function systemRole(): BelongsTo
    {
        return $this->belongsTo(SystemRole::class); 
    }

    /**
     * Gets the bio associated with the user 
     * 
     * @return Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function bio(): HasOne
    {
        return $this->hasOne(UserBio::class); 
    }

    /**
     * Gets all posts that the user has created. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class); 
    }

    /**
     * Gets all the User's likes. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function likes(): HasMany
    {
        return $this->hasMany(Like::class); 
    }

    /**
     * Gets all the groups that the user is part of. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class); 
    }

    /**
     * Gets all comments the User has posted
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class); 
    }
       
}
