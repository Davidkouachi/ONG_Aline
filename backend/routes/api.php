<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SelectController;
use App\Http\Controllers\PublicationController;

Route::get('/me', [AuthController::class, 'me']);

Route::post('/login', [AuthController::class, 'login']);

Route::put('/resetPasswordEmail', 
        [AuthController::class, 'resetPasswordEmail']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/checkMe', [AuthController::class, 'checkMe']);

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/logout-all-devices', [AuthController::class, 'logoutAllDevices']);
});

// admin -----------------------------------------------------

$prefix = "v1";

Route::prefix($prefix)->middleware('auth:sanctum')->group(function () {

    //----------- Insert -------------------//
    Route::post('/add_pub', 
        [PublicationController::class, 'insertUpPub']);
    Route::post('/add_Imagepub/{uid}', 
        [PublicationController::class, 'insertImgPub']);

    //----------- Get -------------------//
    Route::get('/get_pubAll', 
        [PublicationController::class, 'getPubAll']);

    //----------- Update -------------------//
    Route::put('/up_pub/{uid}', 
        [PublicationController::class, 'insertUpPub']);
    Route::put('/up_pubStatut/{uid}/{statut}', 
        [PublicationController::class, 'up_pubStatut']);

    //----------- Delete -------------------//
    Route::delete('/delete_pub/{uid}', 
        [PublicationController::class, 'delete_pub']);
    Route::delete('/delete_pubImg/{uid}', 
        [PublicationController::class, 'delete_pubImg']);

    //----------- Select -------------------//
    Route::get('/select_type_publication', 
        [SelectController::class, 'select_type_publication']);
    Route::get('/select_mode_paiement', 
        [SelectController::class, 'select_mode_paiement']);

});

// site web -----------------------------------------------------

$prefixWeb = "v1";

Route::prefix($prefixWeb)->group(function () {

    Route::get('/web/publications/activites', 
        [PublicationController::class, 'getActivites']);
    Route::get('/web/publications/conseils', 
        [PublicationController::class, 'getConseils']);

});
