<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $petugas = Auth::user();

        // Get assigned events statistics
        $totalEvents = $petugas->events()->count();
        $upcomingEvents = $petugas->events()
            ->where('start_datetime', '>', now())
            ->count();
        $ongoingEvents = $petugas->events()
            ->where('start_datetime', '<=', now())
            ->where('end_datetime', '>=', now())
            ->count();

        // Get personal examination statistics
        $totalExaminations = $petugas->examinations()->count();
        $thisMonthExaminations = $petugas->examinations()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Get upcoming events (next 5)
        $upcomingEventsList = $petugas->events()
            ->where('start_datetime', '>', now())
            ->orderBy('start_datetime', 'asc')
            ->limit(5)
            ->get();

        // Get recent examinations
        $recentExaminations = $petugas->examinations()
            ->with(['donor', 'event'])
            ->latest()
            ->limit(5)
            ->get();

        $stats = [
            'total_events' => $totalEvents,
            'upcoming_events' => $upcomingEvents,
            'ongoing_events' => $ongoingEvents,
            'total_examinations' => $totalExaminations,
            'this_month_examinations' => $thisMonthExaminations,
        ];

        return view('petugas.dashboard', compact('stats', 'upcomingEventsList', 'recentExaminations'));
    }
}
