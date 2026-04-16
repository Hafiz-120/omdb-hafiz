<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/',[AuthController::class,'index'])->name('login');
Route::get('/register',[AuthController::class,'register']);
Route::post('/register',[AuthController::class,'register_process'])
->name('singup');




Route::get('/dashboard', function(){
    return view('controlpanel.dashboard');
});

Route::get('/Fav', function(){
    return view('controlpanel.Fav');
});
