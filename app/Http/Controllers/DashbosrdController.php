<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashbosrdController extends Controller
{
    public function index()
    {
        return view('dashboard.index');
    }
}
