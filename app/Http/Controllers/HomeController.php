<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        return view('portofolio');
    }

    public function AboutMe()
    {
        $myjob = DB::table('my_job')->get();

        return view('about-me', compact('myjob'));
    }
}
