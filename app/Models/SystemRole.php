<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * SystemRole Model
 * 
 * Represents the system role a user can take up in the system. 
 * 
 * @property int $id
 * @property string $access_level
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read App\Models\User $users
 */

class SystemRole extends Model
{   
    /**
     * Method that gets the users associated witha  specific system role. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users():HasMany
    {
        return $this->hasMany(User::class); 
    }
}
