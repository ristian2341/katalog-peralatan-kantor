<?php

namespace App\Policies;

use App\Models\Team;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user, Team $team): bool
    {
        return $user->role === 'admin' && $user->belongsToTeam($team);
    }
}
