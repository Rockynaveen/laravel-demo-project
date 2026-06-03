<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        return view('frontend.pages.home');
    }
     public function vendors()
    {
        return view('frontend.pages.vendors');
    }
      public function blogs()
    {
        return view('frontend.pages.blogs');
    }
    public function realwedding()
    {
        return view('frontend.pages.realwedding');
    }
}
