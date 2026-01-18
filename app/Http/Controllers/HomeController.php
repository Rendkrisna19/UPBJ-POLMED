<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $role = Auth::user()->role;
            if ($role === 'super_admin') return redirect()->route('dashboard.super');
            if ($role === 'admin') return redirect()->route('dashboard.admin');
            if ($role === 'user') return redirect()->route('dashboard.user');
        }
        return redirect()->route('login');
    }
}