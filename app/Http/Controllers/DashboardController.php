<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
   public function index()
{
    // Asumsi Anda memiliki kolom 'role' di tabel users
    if (auth()->user()->role == 'admin') {
        return redirect()->route('admin.home');
    }

    return redirect()->route('dashboard');
}
}