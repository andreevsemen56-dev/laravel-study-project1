<?php

namespace App\Http\Controllers;

class CityController extends Controller
{
    public function show(string $name)
    {
        return 'Город: ' . $name;
    }
}
