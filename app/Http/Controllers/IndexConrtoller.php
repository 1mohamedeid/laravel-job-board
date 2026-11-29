<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexConrtoller extends Controller
{
    function index(){
        return view('index');
    }
    function about(){
        return view('about', ['pageTilte' => 'About Page']);
    }
    function contact(){
        return view('contact', ['pageTilte' => 'Contact Page']);
    }
    function me(){
        return view('me', ['pageTitle' => 'Protofile']);
    }
}
