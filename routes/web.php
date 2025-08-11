<?php

use App\Livewire\ControlMain;
use App\Livewire\PlateMain;
use App\Livewire\RecordMain;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\VehicleMain;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');

    Route::get('/vehiculos',VehicleMain::class)->name('vehiculos');
    Route::get('/placas',PlateMain::class)->name('placas');
    Route::get('/control',ControlMain::class)->name('control');
    Route::get('/registro',RecordMain::class)->name('registro');
});

require __DIR__.'/auth.php';
