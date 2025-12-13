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

Route::prefix('allergeen')->name('Allergeen.')->group(function () {
    Route::get('/', [AllergeenController::class, 'index'])->name('index');
    Route::get('/create', [AllergeenController::class, 'create'])->name('create');
    Route::post('/', [AllergeenController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [AllergeenController::class, 'edit'])->whereNumber('id')->name('edit');
    Route::put('/update/{id}', [AllergeenController::class, 'update'])->whereNumber('id')->name('update');
    Route::delete('/{id}', [AllergeenController::class, 'destroy'])->whereNumber('id')->name('destroy');
});

Route::prefix('magazijn')->name('magazijn.')->group(function () {
    // Overzicht magazijn
    Route::get('/', [MagazijnController::class, 'index'])->name('index');
    
    // User Story 1: Leveringsinformatie
    Route::get('/leveringinfo/{productId}', [MagazijnController::class, 'leveringinfo'])
        ->whereNumber('productId')
        ->name('leveringinfo');
    
    // User Story 2: Allergenen per product
    Route::get('/allergenen/{productId}', [ProductAllergeenController::class, 'show'])
        ->whereNumber('productId')
        ->name('allergenen');
});

// USER STORY 1: Overzicht Leveranciers
Route::prefix('leverancier')->name('leverancier.')->group(function () {
    Route::get('/', [LeverancierController::class, 'index'])->name('index');
    Route::get('/{leverancierId}/producten', [LeverancierController::class, 'showProducts'])
        ->whereNumber('leverancierId')
        ->name('products');
});

// USER STORY 2: Toevoegen Zendingen
Route::prefix('delivery')->name('delivery.')->group(function () {
    Route::get('/create/{leverancierId}/{productId}', [ProductDeliveryController::class, 'create'])
        ->whereNumber('leverancierId')
        ->whereNumber('productId')
        ->name('create');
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

// Helpful fallback to catch unknown routes (optional, for debugging)
Route::fallback(function () {
    abort(404, 'Route not found');
});

require __DIR__.'/auth.php';
