<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = 120;
        $revenue = 12000000;
        return view('dashboard', compact('totalUsers', 'revenue'));
    }
}
