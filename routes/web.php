<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TestimonianzaController;
use App\Http\Controllers\ContattoController;

/*
|--------------------------------------------------------------------------
| Rotte Pubbliche
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => view('welcome'));
Route::get('/chi-siamo', fn() => view('chi-siamo'));
Route::get('/servizi', fn() => view('servizi'));
Route::get('/portfolio', fn() => view('portfolio'));
Route::get('/pet-friendly', fn() => view('pet-friendly'));
Route::get('/nocancer', fn() => view('nocancer'));

// ✅ Pagina contatti con form
Route::get('/contatti', [ContattoController::class, 'mostra'])->name('contatti.mostra');
Route::post('/contatti', [ContattoController::class, 'invia'])->name('contatti.invia');

// ✅ Invio testimonianza
Route::post('/invia-testimonianza', [TestimonianzaController::class, 'invia'])->name('testimonianza.invia');

/*
|--------------------------------------------------------------------------
| Rotte Protette (autenticazione)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', fn() => view('dashboard'))->middleware(['auth', 'verified'])->name('dashboard');
Route::get('language/{locale}', [App\Http\Controllers\LanguageController::class, 'changeLanguage'])->name('language.switch');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
