<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JeuxController;
use App\Http\Controllers\ZoomController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('jeux', 
[JeuxController::class, 'index'])->name('jeux.index');// pour faire les routes à tout jamais
// URL, classe avec sa méthode et nom

Route::get('zoom', 
[ZoomController::class, 'index'])->name('jeux.pageZoom');