<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
Route::get('/', [PageController::class,'home'])->name('home');
Route::get('/blog/{post}', [PageController::class,'show'])->name('blog.show');
Route::middleware('guest')->group(function(){
 Route::view('/login','pages.login')->name('login');
 Route::post('/login',[PageController::class,'login'])->middleware('throttle:10,1');
 Route::view('/register','pages.register')->name('register');
 Route::post('/register',[PageController::class,'register'])->middleware('throttle:10,1');
});
Route::middleware('auth')->group(function(){
 Route::get('/account',[\App\Http\Controllers\AccountController::class,'show'])->name('account');
 Route::patch('/account',[\App\Http\Controllers\AccountController::class,'update'])->middleware('throttle:10,1')->name('account.update');
 Route::put('/account/password',[\App\Http\Controllers\AccountController::class,'password'])->middleware('throttle:5,1')->name('account.password');
 Route::post('/logout',[PageController::class,'logout'])->name('logout');
 Route::get('/dashboard',[PageController::class,'dashboard'])->name('dashboard');
 Route::get('/create-blog',[PageController::class,'create'])->name('create');
 Route::post('/blog',[PageController::class,'store'])->name('blog.store');
 Route::get('/blog/{post}/edit',[PageController::class,'edit'])->name('blog.edit');
 Route::put('/blog/{post}',[PageController::class,'update'])->name('blog.update');
 Route::delete('/blog/{post}',[PageController::class,'destroy'])->name('blog.destroy');
});
