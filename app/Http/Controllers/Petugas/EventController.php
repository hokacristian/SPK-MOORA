<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        $petugas = Auth::user();
        $events = $petugas->events()->orderBy('start_datetime', 'desc')->paginate(10);

        return view('petugas.events.index', compact('events'));
    }

    public function show(Event $event)
    {
        $petugas = Auth::user();

        // Ensure the petugas is assigned to this event
        if (!$petugas->events->contains($event->id)) {
            abort(403, 'Anda tidak memiliki akses ke event ini.');
        }

        // Get examinations for this event by this petugas
        $examinations = $event->examinations()
            ->where('petugas_id', $petugas->id)
            ->with('donor')
            ->latest()
            ->paginate(10);

        // Statistics for this event
        $totalExaminations = $event->examinations()
            ->where('petugas_id', $petugas->id)
            ->count();

        $layakCount = $event->examinations()
            ->where('petugas_id', $petugas->id)
            ->where('status', 'layak')
            ->count();

        $tidakLayakCount = $event->examinations()
            ->where('petugas_id', $petugas->id)
            ->where('status', 'tidak_layak')
            ->count();

        $stats = [
            'total_examinations' => $totalExaminations,
            'layak_count' => $layakCount,
            'tidak_layak_count' => $tidakLayakCount,
        ];

        return view('petugas.events.show', compact('event', 'examinations', 'stats'));
    }
}
