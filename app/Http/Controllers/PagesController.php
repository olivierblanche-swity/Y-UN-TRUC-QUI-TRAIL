<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class PagesController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function notFound(): Response
    {
        return response()->view('pages.not_found', [], 404);
    }
}
