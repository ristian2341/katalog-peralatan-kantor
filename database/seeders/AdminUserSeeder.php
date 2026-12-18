<?php

namespace Database\Seeders;

use App\Actions\Teams\CreateTeam;
use App\Models\User;
use Illuminate\Database\Seeder;
use LogicException;

class AdminUserSeeder extends Seeder
{
    public function run(CreateTeam $createTeam): void
    {
        if (! app()->isLocal()) {
            throw new LogicException('The demo admin account may only be seeded locally.');
        }

        $user = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => 'admin',
            ],
        );

        $user->forceFill(['role' => 'admin'])->save();

        if (! $user->personalTeam()) {
            $createTeam->handle($user, 'Admin Workspace', isPersonal: true);
        }
    }
}
