<?php

namespace App\Http\Controllers;

use App\Models\ELearning;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('home');
    }
    public function home(){
        $Elearnings = ELearning::orderBy('id', 'desc')->take(3)->get();
        return view('frontend.home',compact('Elearnings'));
    }
}
