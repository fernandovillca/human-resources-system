<?php

use App\Livewire\Admin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('companias')->name('companies.')->group(function () {
        Route::get('/', Admin\Companies\Index::class)->name('index');
        Route::get('/crear', Admin\Companies\Create::class)->name('create');
        Route::get('/{id}/editar', Admin\Companies\Edit::class)->name('edit');
    });

    Route::middleware('company.context')->group(function () {

        Route::prefix('departamentos')->name('departments.')->group(function () {
            Route::get('/', Admin\Departments\Index::class)->name('index');
            Route::get('/crear', Admin\Departments\Create::class)->name('create');
            Route::get('/{id}/editar', Admin\Departments\Edit::class)->name('edit');
        });

        Route::prefix('designaciones')->name('designations.')->group(function () {
            Route::get('/', Admin\Designations\Index::class)->name('index');
        });
    });
});

require __DIR__ . '/settings.php';
