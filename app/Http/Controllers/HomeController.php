<?php

namespace App\Http\Controllers;

use App\Models\Business;

class HomeController extends Controller
{
    public function index()
    {
        $businesses = Business::with('website')->latest()->get();

        return view('dashboard', compact('businesses'));
    }
}