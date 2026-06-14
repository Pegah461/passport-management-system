<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'role:citizen|officer|admin'])->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');
    Route::post('/logout', App\Livewire\Actions\Logout::class)->name('logout');
});

Route::group(['middleware' => ['can:manage app']], function () {
    // Admin routes go here in later steps
});

require __DIR__ . '/auth.php';