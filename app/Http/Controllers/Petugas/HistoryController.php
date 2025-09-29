<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        $examinations = Auth::user()->examinations()
            ->with('donor', 'event')
            ->latest()
            ->paginate(15);

        return view('petugas.history.index', compact('examinations'));
    }
}
