<?php

namespace Modules\Frontend\Http\Controllers;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        return view('frontend::home.index');
    }
}
