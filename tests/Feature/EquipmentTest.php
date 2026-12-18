<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class EquipmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admins_can_create_update_and_delete_equipment(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $team = $admin->currentTeam;

        $this->actingAs($admin)
            ->post(route('equipment.store'), $this->equipmentData())
            ->assertRedirect(route('equipment.index'));

        $equipment = Equipment::query()->where('team_id', $team->id)->firstOrFail();

        $this->actingAs($admin)
            ->get(route('equipment.edit', $equipment))
            ->assertOk();

        $this->actingAs($admin)
            ->patch(route('equipment.update', $equipment), $this->equipmentData(['name' => 'Shared Laptop']))
            ->assertRedirect(route('equipment.index'));

        $this->assertDatabaseHas('equipment', [
            'id' => $equipment->id,
            'name' => 'Shared Laptop',
        ]);

        $this->actingAs($admin)
            ->patch(route('equipment.update', $equipment), $this->equipmentData(['name' => 'Updated Laptop']))
            ->assertRedirect(route('equipment.index'));

        $this->assertDatabaseHas('equipment', [
            'id' => $equipment->id,
            'name' => 'Updated Laptop',
        ]);

        $this->actingAs($admin)
            ->delete(route('equipment.destroy', $equipment))
            ->assertRedirect(route('equipment.index'));

        $this->assertDatabaseMissing('equipment', ['id' => $equipment->id]);
    }

    public function test_viewers_can_view_equipment_but_cannot_manage_it(): void
    {
        $viewer = User::factory()->create();
        $viewer->forceFill(['role' => 'viewer'])->save();
        $otherTeam = Team::factory()->create();
        $equipment = $otherTeam->equipment()->create($this->equipmentData());

        $this->actingAs($viewer)
            ->get(route('equipment.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('equipment/Index')
                ->has('equipment', 1)
                ->where('equipment.0.id', $equipment->id)
                ->where('canManage', false),
            );

        $this->actingAs($viewer)
            ->get(route('equipment.create'))
            ->assertForbidden();

        $this->actingAs($viewer)
            ->patch(route('equipment.update', $equipment), $this->equipmentData(['name' => 'Changed by viewer']))
            ->assertForbidden();

        $this->actingAs($viewer)
            ->delete(route('equipment.destroy', $equipment))
            ->assertForbidden();
    }

    public function test_admins_can_manage_equipment_from_any_team(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $otherTeam = Team::factory()->create();
        $equipment = $otherTeam->equipment()->create($this->equipmentData());

        $this->actingAs($admin)
            ->get(route('equipment.edit', $equipment))
            ->assertOk();
    }

    public function test_equipment_codes_must_be_unique_across_all_teams(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $otherTeam = Team::factory()->create();
        $otherTeam->equipment()->create($this->equipmentData());

        $this->actingAs($admin)
            ->post(route('equipment.store'), $this->equipmentData())
            ->assertSessionHasErrors('code');
    }

    /**
     * @return array<string, mixed>
     */
    private function equipmentData(array $overrides = []): array
    {
        return [
            'code' => 'INV-001',
            'name' => 'Laptop',
            'category' => 'Elektronik',
            'quantity' => 3,
            'condition' => 'baik',
            'location' => 'Ruang administrasi',
            'notes' => null,
            ...$overrides,
        ];
    }
}
