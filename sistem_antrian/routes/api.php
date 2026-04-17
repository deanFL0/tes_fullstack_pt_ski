<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/antrian', [App\Http\Controllers\Antrian::class, 'store']);
