<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuteurApiController;
use App\Http\Controllers\Api\UGBApiController;
use App\Http\Controllers\OuvrageUGBController;



/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/



Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/auteurs', [AuteurApiController::class, 'index']);

Route::post('/emprunter', [UGBApiController::class, 'empruntDepuisUAD']);


Route::get('/ouvrages', [UGBApiController::class, 'tousLesOuvrages']);

Route::post('/maj-stock', [UGBApiController::class, 'majStock']);

Route::get('/ouvrages-par-ids', [OuvrageUGBController::class, 'ouvragesParIds']);

Route::get('/ouvrage/{id}', [UGBApiController::class, 'getOuvrageById']);

Route::get('/etudiants', [UGBApiController::class, 'index']);


use App\Models\OuvrageUGB;

Route::post('/retourner', function (Request $request) {
    $idOuv = $request->input('idOuv');

    $ouvrage = OuvrageUGB::find($idOuv);

    if (!$ouvrage) {
        return response()->json(['message' => 'Ouvrage introuvable'], 404);
    }

    $ouvrage->increment('stock');

    return response()->json(['message' => 'Stock mis à jour']);
});


Route::get('/auteurs', [UGBApiController::class, 'indexAut']);

