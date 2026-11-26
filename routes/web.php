<?php

use app\Http\Controllers\Controller;
use App\Http\Controllers\VisiteurController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/connecter', [VisiteurController:: class, 'login']);

Route::post('/authentifier', [VisiteurController:: class, 'auth']);

Route::get('/déconnecter', [VisiteurController:: class, 'logout']);

Route::post('/sortir', [VisiteurController:: class, 'signOut']);
