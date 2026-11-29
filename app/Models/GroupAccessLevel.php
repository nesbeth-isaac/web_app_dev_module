<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * GroupAccessLevel model
 * 
 * Represents the access levels a user can have when in a group. 
 * 
 * @property int $id
 * @property int string $access_level
 * @property \Illuminate\Support\Carbon|null $created_at 
 * @property \Illuminate\Support\Carbon|null $updated_at 
 * 
 * @property-read App\Models\GroupUser $groupUsers
 */
class GroupAccessLevel extends Model

{
    /**
     * Method that gets all the combinations of user and group associated with a particular group
     * access level. 
     * 
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function groupUsers(): HasMany
    {
        return $this->hasMany(GroupUser::class); 
    }
    
}

