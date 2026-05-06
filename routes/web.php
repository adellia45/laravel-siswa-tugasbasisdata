<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', function () {
    return redirect()->route('online.index');
});
Route::resource('online', ProductController::class);

