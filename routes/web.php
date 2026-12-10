<?php

use app\Http\Controllers\Controller;
use App\Http\Controllers\VisiteurController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FraisController;


Route::get('/', function () {
    return view('home');
});

Route::get('/connecter', [VisiteurController:: class, 'login']);

Route::post('/authentifier', [VisiteurController:: class, 'auth']);

Route::get('/deconnecter', [VisiteurController:: class, 'logout']);

Route::get('/listerFrais', [FraisController:: class, 'listFrais']);

Route::get('/ajoutFrais', [FraisController:: class, 'addFrais']);
