<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PagesController extends Controller
{
    public function home() :View
    {
        return view('pages.home');
    }
}
