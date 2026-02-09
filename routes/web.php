<?php

use App\Http\Controllers\Api\AdController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ads/{ad}/view', [AdController::class, 'view']);
