<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [MainController::class, 'index'])->name('home');
Route::get('/about-us', function () {
    return view('about');
})->name('about');
Route::get('/contacts', function() {
    $contacts = [
        'email' => 'newswiremail@example.com',
        'phone' => '+7 (999) 888-77-66',
        'address' => 'Россия, Москва'
    ];

    return view('contacts', ['contacts' => $contacts]);
})->name('contacts');
Route::get('/galery/{id}', [MainController::class, 'galery'])->whereNumber('id');
Route::get('/signin', [AuthController::class, 'create'])->name('signin');
Route::post('/signin', [AuthController::class, 'registration']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/articles', [ArticleController::class, 'index'])
    ->name('articles');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/articles/create', [ArticleController::class, 'create'])
        ->name('articles.create');

    Route::post('/articles', [ArticleController::class, 'store'])
        ->name('articles.store');

    Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])
        ->name('articles.edit');

    Route::put('/articles/{article}', [ArticleController::class, 'update'])
        ->name('articles.update');

    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])
        ->name('articles.destroy');
    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])
    ->name('comments.store');

    Route::get('/comments/{comment}/edit', [CommentController::class, 'edit'])
        ->name('comments.edit');

    Route::put('/comments/{comment}', [CommentController::class, 'update'])
        ->name('comments.update');

    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');
    
    Route::get('/moderation', [CommentController::class, 'moderation'])
    ->name('comments.moderation');

    Route::patch('/comments/{comment}/approve', [CommentController::class, 'approve'])
        ->name('comments.approve');

    Route::delete('/comments/{comment}/reject', [CommentController::class, 'reject'])
        ->name('comments.reject');
});

Route::get('/articles/{article}', [ArticleController::class, 'show'])
    ->name('articles.show')->middleware('article.view');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
Route::post(
    '/notifications/{notification}/read',
    [NotificationController::class, 'read']
)
    ->middleware('auth:sanctum')
    ->whereUuid('notification')
    ->name('notifications.read');