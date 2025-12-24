<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CourceController;
use App\Http\Controllers\StudentCourceController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;

    Route::get('/',[StudentController::class,'signup'])->name('signup');
    Route::get('/login',[StudentController::class,'login'])->name('login');
    Route::post('/login-submit',[StudentController::class,'loginSubmit'])->name('login-submit');
    Route::post('/signup-submit',[StudentController::class,'signupSubmit'])->name('signup-submit');

Route::middleware('student')->group(function(){
    Route::get('/dashboard',[StudentController::class,'dashboard'])->name('dashboard');
    Route::get('/profil',[StudentController::class,'profile'])->name('profile');
    Route::get('logout',[StudentController::class,'logout'])->name('logout');
    Route::post('profile-Update',[StudentController::class,'profileUpdate'])->name('profile-update');
    Route::resource('post',PostController::class);
    Route::post('comment-post/{id}',[CommentController::class,'commentPost'])->name('comment-post');
    Route::get('post/{post}/Like',[LikeController::class,'like'])->name('like');
    Route::get('cource',[StudentCourceController::class,'cources'])->name('cource');
    route::get('cource-add/{cource_id}',[StudentCourceController::class,'courceAdd'])->name('cource-add');

});

Route::prefix('admin')->group(function(){
    Route::get('/',[AdminController::class,'login'])->name('admin-login');
    Route::get('/signup',[AdminController::class,'signup'])->name('admin-signup');
    Route::post('/signup-submit',[AdminController::class,'signupSubmit'])->name('admin-signup-submit');
    Route::post('login-submit',[AdminController::class,'loginSubmit'])->name('admin-login-submit');

    Route::middleware('admin')->group(function(){
    Route::get('/dashboard',[AdminController::class,'dashboard'])->name('admin-dashboard');
    Route::get('/logout',[AdminController::class,'logout'])->name('admin-logout');
    Route::get('/students',[StudentController::class,'students'])->name('admin-student');
    Route::get('/Posts',[AdminController::class,'post'])->name('admin-post');
    Route::resource('/cource',CourceController::class);
    Route::get('student-delete/{id}',[StudentController::class,'StudentDelete'])->name('student-delete');
    Route::get('student-cource/{cource_id}',[StudentCourceController::class,'allusers'])->name('allcource-users');
    Route::get('student-cource-remove/{id}/{cource_id}',[StudentCourceController::class,'studentRemove'])->name('student-cource-delet');
    Route::get('cource-student/{id}',[StudentCourceController::class,'studentAllCource'])->name('student-cource');
    Route::get('post-deleted-admin/{id}',[AdminController::class,'postDelete'])->name('post-delete');
    });
    Route::get('cource-delted/{id}',[AdminController::class,'courceDelete'])->name('cource-delete');
});