<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.static.about');
    }

    public function features()
    {
        return view('pages.static.features');
    }

    public function contact()
    {
        return view('pages.static.contact');
    }

    public function faq()
    {
        return view('pages.static.faq');
    }
}
