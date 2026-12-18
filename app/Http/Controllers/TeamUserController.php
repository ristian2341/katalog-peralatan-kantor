<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class TeamUserController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->currentTeam instanceof Team, 403);

        $team = $user->currentTeam;
        Gate::authorize('viewAny', [User::class, $team]);

        $members = $team->members()
            ->select(['users.id', 'users.name', 'users.username', 'users.email', 'users.role'])
            ->orderBy('users.name')
            ->get()
            ->map(fn ($member) => [
                'id' => $member->id,
                'username' => $member->username,
                'name' => $member->name,
                'email' => $member->email,
                'role' => $member->role,
                'teamRole' => $member->pivot->role->label(),
            ]);

        return Inertia::render('users/Index', [
            'members' => $members,
        ]);
    }
}
