<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ministereController extends Controller
{
    public function index(): View{
        return view('ministere.index');
    }

    public function auth(): View{
        return view('ministere.auth');
    }
}
