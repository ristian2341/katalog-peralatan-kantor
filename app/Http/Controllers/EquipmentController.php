<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveEquipmentRequest;
use App\Models\Equipment;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class EquipmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Equipment::class);

        return Inertia::render('equipment/Index', [
            'equipment' => Equipment::query()->orderBy('name')->get(),
            'canManage' => $request->user()->can('create', Equipment::class),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        Gate::authorize('create', Equipment::class);

        return Inertia::render('equipment/Form', [
            'equipment' => null,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SaveEquipmentRequest $request): RedirectResponse
    {
        $team = $this->currentTeam($request);
        $team->equipment()->create($request->validated());
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Peralatan berhasil ditambahkan.']);

        return to_route('equipment.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Equipment $equipment): Response
    {
        $this->authorizeEquipment($equipment, 'update');

        return Inertia::render('equipment/Form', [
            'equipment' => $equipment,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SaveEquipmentRequest $request, Equipment $equipment): RedirectResponse
    {
        $equipment->update($request->validated());
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Peralatan berhasil diperbarui.']);

        return to_route('equipment.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipment $equipment): RedirectResponse
    {
        $this->authorizeEquipment($equipment, 'delete');
        $equipment->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Peralatan berhasil dihapus.']);

        return to_route('equipment.index');
    }

    private function currentTeam(Request $request): Team
    {
        $team = $request->user()->currentTeam;
        abort_unless($team instanceof Team, 403);

        return $team;
    }

    private function authorizeEquipment(Equipment $equipment, string $ability): void
    {
        Gate::authorize($ability, $equipment);
    }
}
