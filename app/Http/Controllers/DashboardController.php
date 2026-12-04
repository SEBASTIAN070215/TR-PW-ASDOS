<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function admin()
    {
        return view('dashboard');
    }

    public function user()
    {
        return view('dashboard');
    }
}