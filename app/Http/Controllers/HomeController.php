<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('index');  // This will return the 'index.blade.php' view
    }

    public function men()
    {
        return view('men');  // This will return the 'men.blade.php' view
    }

    public function women()
    {
        return view('women');  // This will return the 'women.blade.php' view
    }

    public function kids()
    {
        return view('kids');  // This will return the 'kids.blade.php' view
    }
}