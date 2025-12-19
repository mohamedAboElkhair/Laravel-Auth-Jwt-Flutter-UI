<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/clear-cache', function () {
    $exitCode = Artisan::call('optimize:clear');
    // return what you want
});

Route::group([

    'middleware' => 'api',
    //  'namespace' => 'App\Http\Controllers',
    'prefix' => 'auth'

], function ($router) {

    Route::POST('login', [AuthController::class, 'login']);
    Route::GET('showByUser/{id}', [AuthController::class, 'showByUser'])->middleware('JwtMiddleware');
    Route::POST('register', [AuthController::class, 'register']);
    Route::POST('logout', [AuthController::class, 'logout']);
    Route::POST('refresh', [AuthController::class, 'refresh'])->middleware('JwtMiddleware');
    Route::POST('me', [AuthController::class, 'me'])->middleware('JwtMiddleware');
    Route::POST('index', [AuthController::class, 'index'])->middleware('JwtMiddleware');
    Route::POST('users', [AuthController::class, 'users'])->middleware('JwtMiddleware');

    Route::POST('adduser', [AuthController::class, 'adduser'])->middleware('JwtMiddleware');
    Route::POST('update/{id}', [AuthController::class, 'update'])->middleware('JwtMiddleware');
    Route::POST('updateByUser/{id}', [AuthController::class, 'updateByUser'])->middleware('JwtMiddleware');
    Route::POST('forgetPasword', [AuthController::class, 'forgetPassword']);
    Route::POST('restPassword', [AuthController::class, 'resetPassword']);

    Route::DELETE('destroy/{id}', action: [AuthController::class, 'destroy'])->middleware('JwtMiddleware');
});
