<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Page2Controller extends Controller
{
    public function page2()
    {
        return view('pets.page2');
    }
}

