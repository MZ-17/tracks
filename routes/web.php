<?php

use App\Http\Controllers\ClasseResourceController;
use App\Http\Controllers\DepartementResourceController;
use App\Http\Controllers\EnseignantResourceController;
use App\Http\Controllers\EtudiantResourceController;
use App\Http\Controllers\FiliereResourceController;
use App\Http\Controllers\HomeResourceController;
use App\Http\Controllers\NiveauResourceController;
use App\Http\Controllers\ParentResourceController;
use App\Http\Controllers\ResponsableResourceController;
use App\Http\Controllers\RolePermissionResourceController;
use App\Http\Controllers\UserResourceController;
use Illuminate\Support\Facades\Route;

/* Route::get('/', function () {
    return view('welcome');
});*/
Route::get('/', [HomeResourceController::class, 'index']);
// Route::get('/departement', [DepartementResourceController::class, 'index']);

Route::prefix('departements')
    ->name('departements.')
    ->controller(DepartementResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        Route::put('/update/', 'update')->name('update');
        Route::delete('/delete', 'destroy')->name('destroy');
    });

Route::prefix('filieres')
    ->name('filieres.')
    ->controller(FiliereResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        Route::put('/update', 'update')->name('update');
        Route::delete('/delete', 'destroy')->name('destroy');
    });

Route::prefix('niveaux')
    ->name('niveaux.')
    ->controller(NiveauResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        Route::put('/update', 'update')->name('update');
        Route::delete('/delete', 'destroy')->name('destroy');
    });

Route::prefix('users')
    ->name('users.')
    ->group(function () {
        Route::get('/', [UserResourceController::class, 'index'])->name('index');
        Route::post('/', [UserResourceController::class, 'store'])->name('store');
        Route::put('/{user}', [UserResourceController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserResourceController::class, 'destroy'])->name('destroy');
        Route::get('/show/{user}', [UserResourceController::class, 'show'])->name('show');
    });

Route::prefix('classes')
    ->name('classes.')
    ->controller(ClasseResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        Route::put('/update', 'update')->name('update');
        Route::delete('/delete', 'destroy')->name('destroy');
    });

Route::prefix('roles')
    ->name('roles.')
    ->controller(RolePermissionResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'storeRole')->name('store');
        Route::put('/update', 'updateRole')->name('update');
        Route::delete('/delete', 'destroyRole')->name('destroy');
        Route::post('/permissions/store', 'storePermission')->name('permissions.store');
        Route::put('/permissions/update', 'updatePermission')->name('permissions.update');
        Route::delete('/permissions/delete', 'destroyPermission')->name('permissions.destroy');
    });

Route::prefix('etudiants')
    ->name('etudiants.')
    ->controller(EtudiantResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        Route::put('/update', 'update')->name('update');
        Route::delete('/delete', 'destroy')->name('destroy');
    });

Route::prefix('enseignants')
    ->name('enseignants.')
    ->controller(EnseignantResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        Route::put('/update', 'update')->name('update');
        Route::delete('/delete', 'destroy')->name('destroy');
    });

Route::prefix('responsables')
    ->name('responsables.')
    ->controller(ResponsableResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        Route::put('/update', 'update')->name('update');
        Route::delete('/delete', 'destroy')->name('destroy');
    });

Route::prefix('parents')
    ->name('parents.')
    ->controller(ParentResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        Route::put('/update', 'update')->name('update');
        Route::delete('/delete', 'destroy')->name('destroy');
    });
