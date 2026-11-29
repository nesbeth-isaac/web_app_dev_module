<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * GroupUser model
 * 
 * Pivot table representing the groups users are in. 
 * 
 * @property int $id
 * @property int $group_id
 * @property int $user_id
 * @property int group_access_level_id
 * 
 * @property-read App\Models\GroupAccessLevel $groupAccessLevel
 */
class GroupUser extends Pivot
{
    public function groupAccessLevel(): BelongsTo
    {
        return $this->belongsTo(GroupAccessLevel::class); 
    }

    public function group(): BelongsTo{
        return $this->belongsTo(Group::class); 
    }
    
}
