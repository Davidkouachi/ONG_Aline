<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\LogiqueController;
use App\Http\Controllers\AuthController;

Route::get('/', [Controller::class, 'home'])->name('home');

Route::get('Faire_un_don', 
    [Controller::class, 'fairedons'])->name('fairedons');

Route::get('/Activités/Noel_en_or', 
    [Controller::class, 'noel_or'])->name('noel_or');
Route::get('/Activités/Septembre_en_or', 
    [Controller::class, 'septm_or'])->name('septm_or');

Route::get('/details-activite/{uid}', 
    [Controller::class, 'detailActivite'])
->name('detailActivite');

Route::get('/viewdetails/{uid}', 
    [Controller::class, 'viewdetail'])
->name('viewdetail');

Route::get('/Conseils', [Controller::class, 'conseils'])->name('conseils');

Route::get('/Presentation', [Controller::class, 'presentation'])->name('presentation');
Route::get('/Notre-equipe', [Controller::class, 'notreEquipe'])->name('notreEquipe');
Route::get('Nos-service', [Controller::class, 'nosService'])->name('nosService');
Route::get('/FAQ', [Controller::class, 'faq'])->name('faq');

Route::get('/Contact', [Controller::class, 'contact'])->name('contact');

// ---------------------------------------------

Route::post('/contactNous', 
    [LogiqueController::class, 'contactNous']
)->name('contactNous');

Route::post('/prendreRDV', 
    [LogiqueController::class, 'prendreRDV']
)->name('prendreRDV');

// ---------------------------------------------
Route::get('/Formulaire JSFA', [Controller::class, 'form_jsfa'])->name('form_jsfa');


// -------------------------------------------------------------------

Route::get('/auth/google/redirect', [AuthController::class, 'redirectGoogle']);
Route::get('/auth/google/callback', [AuthController::class, 'callbackGoogle']);


// --------------------------------------------------------------------

Route::fallback(function () {

    return response()->view('pages.errors.404', [], 404);

})->name('fallback');
