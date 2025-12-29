<?php
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
});
require 'inertia.php';


