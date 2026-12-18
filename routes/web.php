<?php

use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\TeamUserController;
use App\Http\Controllers\Teams\TeamInvitationController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::get('/', function (Request $request) {
    if (! $request->user()) {
        return redirect()->route('login');
    }

    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class, SubstituteBindings::class])
    ->group(function () {
        Route::inertia('dashboard', 'Dashboard')->name('dashboard');
        Route::get('users', [TeamUserController::class, 'index'])->name('users.index');
    });

Route::middleware(['auth', 'verified', SubstituteBindings::class])
    ->resource('equipment', EquipmentController::class)
    ->except(['show']);

Route::middleware(['auth'])->group(function () {
    Route::get('invitations/{invitation}/accept', [TeamInvitationController::class, 'accept'])->name('invitations.accept');
});

require __DIR__.'/settings.php';
