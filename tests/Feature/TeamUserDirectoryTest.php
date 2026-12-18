<?php

namespace Tests\Feature;

use App\Enums\TeamRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TeamUserDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admins_can_view_only_members_of_the_current_team(): void
    {
        $admin = User::factory()->create(['name' => 'Admin User']);
        $admin->forceFill(['role' => 'admin'])->save();
        $team = $admin->currentTeam;

        $viewer = User::factory()->create([
            'name' => 'Team Viewer',
            'username' => 'team-viewer',
        ]);
        $team->members()->attach($viewer, ['role' => TeamRole::Member->value]);

        User::factory()->create(['name' => 'Outside User']);

        $this->actingAs($admin)
            ->get(route('users.index', ['current_team' => $team->slug]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('users/Index')
                ->has('members', 2)
                ->where('members.1.username', 'team-viewer')
                ->where('members.1.role', 'viewer')
                ->where('members.1.teamRole', 'Member'),
            );
    }

    public function test_viewers_cannot_view_the_user_directory(): void
    {
        $viewer = User::factory()->create();
        $team = $viewer->currentTeam;

        $this->actingAs($viewer)
            ->get(route('users.index', ['current_team' => $team->slug]))
            ->assertForbidden();
    }
}
