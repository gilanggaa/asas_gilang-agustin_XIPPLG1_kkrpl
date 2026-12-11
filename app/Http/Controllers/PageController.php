<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function dashboard()
    {
        return view('portofolio.dashboard');
    }

    public function about()
    {
        return view('portofolio.about');
    }
}
