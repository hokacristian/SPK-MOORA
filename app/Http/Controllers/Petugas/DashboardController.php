<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Logic for Petugas dashboard (assigned events, personal stats)
        $user = Auth::user();
        // etc.
    }
}
