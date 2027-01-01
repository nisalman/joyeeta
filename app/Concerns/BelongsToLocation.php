<?php

namespace App\Concerns;

use App\location;
use App\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * For records that carry a location_id and are only visible to that location's staff.
 */
trait BelongsToLocation
{
    public function location()
    {
        return $this->belongsTo(location::class);
    }

    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if (! $user->isSuperAdmin()) {
            $query->whereIn($this->qualifyColumn('location_id'), $user->locations()->pluck('id'));
        }
    }
}
