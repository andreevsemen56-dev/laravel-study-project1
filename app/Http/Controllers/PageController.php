<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function show1()
    {
        return 'page one';
    }

    public function show2()
    {
        return 'page two';
    }

    public function show3()
    {
        return 'page three';
    }

    public function about()
    {
        return 'about page';
    }

    public function contacts()
    {
        return 'contacts page';
    }
}
