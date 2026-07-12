<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController; 

Route::get('/', function () {
    return view('welcome');
});

// مسارات الأعضاء
Route::get('/members/create', [MemberController::class, 'create']);
Route::post('/members', [MemberController::class, 'store']);
Route::get('/members', [MemberController::class, 'index']);
Route::delete('/members/{id}', [MemberController::class, 'destroy']);
Route::get('/members/{id}/edit', [MemberController::class, 'edit']);
Route::put('/members/{id}', [MemberController::class, 'update']);