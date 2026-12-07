<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\CommentController;

use App\Http\Controllers\LikeController;
use App\Weather;



use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index'])
->middleware('auth')
    ->name('posts.index');

Route::get('/users', [UserController::class, 'index'])
->middleware('auth')
    ->name('users.index');

Route::get('/users/{id}', [UserController::class, 'show'])
->middleware('auth')
    ->name('users.show');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

Route::post('/likes', [LikeController::class, 'store'])->name('likes.store');

Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');

Route::get('/comments/{id}/edit', [CommentController::class, 'edit'])->name('comments.edit');
Route::put('comments/{id}', [CommentController::class, 'update']) -> name('comments.update');

Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');
Route::delete('[posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy');
Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->name('posts.edit'); 
Route::put('/posts/{id}', [PostController::class, 'update'])->name('posts.update');


Route::get('/groups/create', [GroupController::class, 'create'])
->middleware('auth')
->name('groups.create');

Route::post('/groups/store', [GroupController::class, 'store'])
->middleware('auth')
->name('groups.store');

Route::delete('/groups/{id}/{uId}', [GroupController::class, 'remove_user'])
->middleware('auth')
->name('groups.remove_user');

Route::get('/groups', [GroupController::class, 'index'])
-> middleware('auth')
-> name('groups.index'); 

Route::get('/groups/{id}', [GroupController::class, 'show'])
-> middleware('auth')
-> name('groups.show'); 

Route::post('/groups/{id}/join', [GroupController::class, 'join'])
    ->middleware('auth')
    ->name('groups.join');

Route::get('/posts', [PostController::class, 'index'])
->middleware('auth')
    ->name('posts.index');

app()->singleton('App\Weather', function ($app) { return new Weather(config('services.openweather.key')); });

Route::get('/weather', [PostController::class, 'weather'])
->middleware('auth')
    ->name('posts.weather');



require __DIR__.'/auth.php';
