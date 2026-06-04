<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Page1Controller extends Controller
{
    public function page1()
    {
        return view('pets.page1');
    }
}

