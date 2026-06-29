<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProvinciaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/importar-provincias', 
[ProvinciaController::class, 'importar']);