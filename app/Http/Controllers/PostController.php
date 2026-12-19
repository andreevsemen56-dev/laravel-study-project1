<?php

namespace App\Http\Controllers;

class PostController extends Controller
{
    public function all()
    {
        return 'all posts';
    }

    public function show(int $id)
    {
        return 'Пост №' . $id;
    }
}
