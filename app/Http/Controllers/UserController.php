<?php

namespace App\Http\Controllers;

class UserController extends Controller
{
    public function index()
    {
        return 'users page';
    }

    public function show(string $name)
    {
        return 'Имя: ' . $name;
    }

    public function all()
    {
        return 'all users';
    }

    public function info()
    {
        return 'user info';
    }

    public function showFull(string $surname, string $name)
    {
        return 'Фамилия: ' . $surname . ', имя: ' . $name;
    }
}
