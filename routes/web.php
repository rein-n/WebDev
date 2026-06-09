<?php

use App\Http\Controllers\CalculateController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\utils;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('home', function(){
    return "HOME PAGE";
});

Route::get('about', [AboutController::class, 'index'])-> name('about');

Route::group(['prefix' =>'user'], function(){

    Route::get('edit/{id}/{name}', [UserController::class, 'userEdit'])->name('userEdit');

    Route::get('delete', [UserController::class, 'index'])->name('userDelete');

    Route::get('calculate/{num1}/{num2}', [CalculateController::class, 'index'])->name('calculate');

    Route::get('{id}/{name}', [UserController::class, 'userInputParam'])->name('userDisplay');
    
    Route::get('{id}', [UserController::class, 'userInfo'])->name('userInfo');

    Route::post('add', [UserController::class, 'userAdd'])->name('userAdd');

    });

Route::get('/webpage', function() {
    return view('webpage');
})->name('webpage');

Route::get('form', [FormController::class, 'index'])->name('form');

Route::group(['prefix' => 'post'], function() {
    Route::get('/', [PostController::class, 'index'])->name('post.index');
    Route::post('/', [PostController::class, 'addPost'])->name('post.store');

    Route::get('edit/{id}', [PostController::class, 'editForm'])->name('post.edit-form');
    Route::post('edit/{id}', [PostController::class, 'editSubmit'])->name('post.edit-submit');

    Route::delete('delete/{id}', [PostController::class, 'deletePost'])->name('post.delete');

    Route::get('search', [PostController::class, 'searchPosts'])->name('post.search');
});



Route::fallback(function(){
    return response()->view('fallback', [], 404);
});