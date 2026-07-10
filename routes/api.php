<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/comments', [CommentController::class, 'index']);
Route::post('/comments', [CommentController::class, 'store']);
Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);
Route::put('/comments/{comment}', [CommentController::class, 'update']);

Route::post('/register/step-one', [AuthController::class, 'registerStepOne']);
Route::post('/register/step-two', [AuthController::class, 'registerStepTwo']);
