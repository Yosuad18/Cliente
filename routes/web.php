<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\PersonController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

      
        Route::get('shop/list', [ShopController::class, 'index'])->name('shop.index');
        Route::get('shop/create', [ShopController::class, 'create'])->name('shop.create');
        Route::get('shop/{id}', [ShopController::class, 'show'])->name('shop.show');
        Route::get('shop/{id}/edit', [ShopController::class, 'edit'])->name('shop.edit');
        Route::put('shop/{id}', [ShopController::class, 'update'])->name('shop.update');
        Route::delete('shop/{id}', [ShopController::class, 'destroy'])->name('shop.destroy');
        Route::post('shop/store', [ShopController::class, 'store'])->name('shop.store');

        Route::get('pet/list', [PetController::class, 'index'])->name('pet.index');
        Route::get('pet/create', [PetController::class, 'create'])->name('pet.create');
        Route::get('pet/{id}', [PetController::class, 'show'])->name('pet.show');
        Route::get('pet/{id}/edit', [PetController::class, 'edit'])->name('pet.edit');
        Route::put('pet/{id}', [PetController::class, 'update'])->name('pet.update');
        Route::delete('pet/{id}', [PetController::class, 'destroy'])->name('pet.destroy');
        Route::post('pet/store', [PetController::class, 'store'])->name('pet.store');

        Route::get('person/list', [PersonController::class, 'index'])->name('person.index');
        Route::get('person/create', [PersonController::class, 'create'])->name('person.create');
        Route::get('person/{id}', [PersonController::class, 'show'])->name('person.show');
        Route::get('person/{id}/edit', [PersonController::class, 'edit'])->name('person.edit');
        Route::put('person/{id}', [PersonController::class, 'update'])->name('person.update');
        Route::delete('person/{id}', [PersonController::class, 'destroy'])->name('person.destroy');
        Route::post('person/store', [PersonController::class, 'store'])->name('person.store');


