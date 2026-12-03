<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('pages/home', [
            'title' => 'Home',
        ]);
    }

    public function tentang(): string
    {
        return view('pages/tentang', [
            'title' => 'Tentang Kami',
        ]);
    }
}
