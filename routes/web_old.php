<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PeticioneController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/users/firmas', [UserController::class, 'peticionesFirmadas'])->middleware('auth')->name('users.firmas');

Route::controller(PeticioneController::class)->group(function () {
    Route::get('peticiones/index', 'index')->name('peticiones.index');
    Route::get('mispeticiones', 'listMine')->name('peticiones.mine');
    Route::get('peticionesfirmadas', 'peticionesFirmadas')->name('peticiones.peticionesfirmadas');

    Route::get('peticiones/{id}', 'show')->whereNumber('id')->name('peticiones.show');
    Route::get('peticion/add', 'create')->name('peticiones.create');
    Route::post('peticion', 'store')->name('peticiones.store');
    Route::delete('peticiones/{id}', 'delete')->whereNumber('id')->name('peticiones.delete');
    Route::put('peticiones/{id}', 'update')->whereNumber('id')->name('peticiones.update');
    Route::post('peticiones/firmar/{id}', 'firmar')->whereNumber('id')->name('peticiones.firmar');
    Route::get('peticiones/edit/{id}', 'edit')->whereNumber('id')->name('peticiones.edit');
});

Route::get('categorias/{id}', [CategoriaController::class, 'show'])->whereNumber('id')->name('categorias.show');

Route::get('files/{id}', [FileController::class, 'show'])->whereNumber('id')->name('files.show');

require __DIR__.'/auth.php';
