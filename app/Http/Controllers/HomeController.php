<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function show()
    {
        $dados = [
            'tittle' => 'Home - ' . config('app.name'),
        ];
        return Inertia::render('Home', 
        ['dados' => $dados]);
    }
}
