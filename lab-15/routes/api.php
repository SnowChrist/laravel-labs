<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
// Newswire REST API (lab-15)
Route::post('/register', [\App\Http\Controllers\Api\AuthController::class, 'registration'])
    ->middleware('throttle:10,1');
Route::post('/signin', [\App\Http\Controllers\Api\AuthController::class, 'registration'])
    ->middleware('throttle:10,1');
Route::post('/login', [\App\Http\Controllers\Api\AuthController::class, 'login'])
    ->middleware('throttle:10,1');

Route::get('/articles', [\App\Http\Controllers\Api\ArticleController::class, 'index']);
Route::get('/articles/{article}', [\App\Http\Controllers\Api\ArticleController::class, 'show'])
    ->whereNumber('article')->middleware('article.view');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [\App\Http\Controllers\Api\AuthController::class, 'me']);
    Route::post('/logout', [\App\Http\Controllers\Api\AuthController::class, 'logout']);

    Route::post('/articles', [\App\Http\Controllers\Api\ArticleController::class, 'store']);
    Route::put('/articles/{article}', [\App\Http\Controllers\Api\ArticleController::class, 'update'])
        ->whereNumber('article');
    Route::delete('/articles/{article}', [\App\Http\Controllers\Api\ArticleController::class, 'destroy'])
        ->whereNumber('article');

    Route::post('/articles/{article}/comments', [\App\Http\Controllers\Api\CommentController::class, 'store'])
        ->whereNumber('article');
    Route::get('/comments/moderation', [\App\Http\Controllers\Api\CommentController::class, 'moderation']);
    Route::put('/comments/{comment}', [\App\Http\Controllers\Api\CommentController::class, 'update'])
        ->whereNumber('comment');
    Route::delete('/comments/{comment}', [\App\Http\Controllers\Api\CommentController::class, 'destroy'])
        ->whereNumber('comment');
    Route::patch('/comments/{comment}/approve', [\App\Http\Controllers\Api\CommentController::class, 'approve'])
        ->whereNumber('comment');
    Route::delete('/comments/{comment}/reject', [\App\Http\Controllers\Api\CommentController::class, 'reject'])
        ->whereNumber('comment');

    Route::get('/notifications', [\App\Http\Controllers\Api\NotificationController::class, 'index']);
    Route::post('/notifications/{notification}/read', [\App\Http\Controllers\Api\NotificationController::class, 'read'])
        ->whereUuid('notification');
});
