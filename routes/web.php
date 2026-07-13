<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use Illuminate\Http\Request;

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

// مسارات تسجيل الدخول
Route::get('/login', function () {
    return view('login');
});

Route::post('/login', function (Request $request) {
    $username = $request->username;
    $password = $request->password;

    // التحقق من اسم المستخدم
    if ($username !== 'admin') {
        return back()->withErrors(['message' => 'Invalid username']);
    }

    // التحقق من كلمة المرور
    if ($password !== '123456') {
        return back()->withErrors(['message' => 'Invalid password']);
    }

    // إذا كان كل شيء صحيحاً
    return redirect('/members');
});
Route::get('/members/{id}', [MemberController::class, 'show']);