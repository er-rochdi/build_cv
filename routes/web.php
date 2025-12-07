<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('resumes/{resume}/edit', \App\Livewire\ResumeBuilder::class)
    ->middleware(['auth'])
    ->name('resumes.edit');

Route::get('/cv/{slug}', [\App\Http\Controllers\PublicResumeController::class, 'show'])
    ->name('resumes.public');

require __DIR__.'/auth.php';
