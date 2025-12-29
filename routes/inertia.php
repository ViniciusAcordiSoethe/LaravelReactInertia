<?php
use Inertia\Inertia;
use App\Http\Controllers\HomeController;


Route::get('/home', [HomeController::class, 'show']);

Route::get('/about', function () {
    return Inertia::render('Menu/About');
});
