<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserPageController;
use App\Http\Controllers\BlogPageController;
use App\Http\Controllers\TrashController;

// Home
Route::get('/', function () {
    return redirect('/users');
});

// User Management Routes
Route::get('/users', [UserPageController::class, 'showUsers'])
    ->name('users.index');

Route::get('/users/create', [UserPageController::class, 'create'])
    ->name('users.create');

Route::post('/users', [UserPageController::class, 'saveUser'])
    ->name('users.store');

Route::get('/users/{id}/edit', [UserPageController::class, 'edit'])
    ->name('users.edit');

Route::put('/users/{id}', [UserPageController::class, 'update'])
    ->name('users.update');

Route::delete('/users/{id}', [UserPageController::class, 'deleteUser'])
    ->name('users.destroy');

// Blog Management Routes
Route::get('/blogs', [BlogPageController::class, 'showBlogs'])
    ->name('blogs.index');

Route::get('/blogs/create', [BlogPageController::class, 'showBlogForm'])
    ->name('blogs.create');

Route::post('/blogs', [BlogPageController::class, 'saveBlog'])
    ->name('blogs.store');

Route::get('/blogs/{blog}/edit', [BlogPageController::class, 'editBlog'])
    ->name('blogs.edit');

Route::put('/blogs/{blog}', [BlogPageController::class, 'updateBlog'])
    ->name('blogs.update');

Route::delete('/blogs/{blog}', [BlogPageController::class, 'deleteBlog'])
    ->name('blogs.destroy');

Route::get('/blogs/{blog}', [BlogPageController::class, 'showBlogDetails'])
    ->name('blogs.show');

Route::post('/blogs/{blog}/comments', [BlogPageController::class, 'saveComment'])
    ->name('blogs.comments.store');

Route::delete('/comments/{comment}', [BlogPageController::class, 'deleteComment'])
    ->name('comments.destroy');

// Trash Route
Route::get('/trash', [TrashController::class, 'index'])
    ->name('trash.index');

// Restore the deleted users and blogs routes
Route::patch('/trash/users/{id}/restore', [TrashController::class, 'restoreUser'])
    ->name('trash.users.restore');

Route::patch('/trash/blogs/{id}/restore', [TrashController::class, 'restoreBlog'])
    ->name('trash.blogs.restore');

// Permanently delete users and blogs routes
Route::delete('/trash/users/{id}', [TrashController::class, 'forceDeleteUser'])
    ->name('trash.users.force-delete');

Route::delete('/trash/blogs/{id}', [TrashController::class, 'forceDeleteBlog'])
    ->name('trash.blogs.force-delete');
