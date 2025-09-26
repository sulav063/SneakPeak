<?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\HomeController;

    Route::get('/', [HomeController::class, 'index']);

    // HomeController routes with names
    Route::get('/men', [HomeController::class, 'men'])->name('men');
    Route::get('/women', [HomeController::class, 'women'])->name('women');
    Route::get('/kids', [HomeController::class, 'kids'])->name('kids');
    Route::get('/index', [HomeController::class, 'index'])->name('index');

    Route::view('/home', 'index')->name('home');