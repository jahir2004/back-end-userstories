<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AllergeenController;
use App\Http\Controllers\MagazijnController;
use App\Http\Controllers\ProductAllergeenController;
use App\Http\Controllers\LeverancierController;
use App\Http\Controllers\ProductDeliveryController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/Allergeen',[App\Http\Controllers\AllergeenController::class, 'index'])->name('Allergeen.index');

Route::get('/Allergeen/create',[App\Http\Controllers\AllergeenController::class, 'create'])->name('Allergeen.create');

Route::post('/Allergeen',[App\Http\Controllers\AllergeenController::class, 'store'])->name('Allergeen.store');

Route::delete('/Allergeen/{id}', [AllergeenController::class, 'destroy'])->name('Allergeen.destroy');

Route::get('/Allergeen/edit/{id}', [AllergeenController::class, 'edit'])->name('Allergeen.edit');
Route::put('/Allergeen/update/{id}', [AllergeenController::class, 'update'])->name('Allergeen.update');

Route::prefix('magazijn')->name('magazijn.')->group(function () {
    // Overzicht magazijn
    Route::get('/', [MagazijnController::class, 'index'])->name('index');
    
    // User Story 1: Leveringsinformatie
    Route::get('/leveringinfo/{productId}', [MagazijnController::class, 'leveringinfo'])->name('leveringinfo');
    
    // User Story 2: Allergenen per product
    Route::get('/allergenen/{productId}', [ProductAllergeenController::class, 'show'])->name('allergenen');
});

// USER STORY 1: Overzicht Leveranciers
Route::prefix('leverancier')->name('leverancier.')->group(function () {
    Route::get('/', [LeverancierController::class, 'index'])->name('index');
    Route::get('/{leverancierId}/producten', [LeverancierController::class, 'showProducts'])->name('products');
});

// USER STORY 2: Toevoegen Zendingen
Route::prefix('delivery')->name('delivery.')->group(function () {
    Route::get('/create/{leverancierId}/{productId}', [ProductDeliveryController::class, 'create'])->name('create');
    Route::post('/store', [ProductDeliveryController::class, 'store'])->name('store');
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
    
});

require __DIR__.'/auth.php';
