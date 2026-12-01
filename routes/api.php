
<?php

use App\Http\Controllers\Api\AdminUserController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [LoginController::class, 'loginApi']);
Route::post('/register', [LoginController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('users', UserController::class);
    Route::apiResource('admins', AdminUserController::class);

    Route::get('/users-list', [UserController::class, 'getData'])->name('list-users');
    Route::get('/admins-list', [AdminUserController::class, 'getData'])->name('list-admins');

    Route::post('/logout', [LoginController::class, 'logoutApi']);

});
