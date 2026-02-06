<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function about(): View
    {
        return view('about');
    }

    public function services(): View
    {
        return view('services');
    }

    public function doctors(): View
    {
        return view('doctors');
    }

    public function blog(): View
    {
        return view('blog');
    }

    public function contact(): View
    {
        return view('contact');
    }

    public function booking(): View
    {
        return view('booking');
    }
}
