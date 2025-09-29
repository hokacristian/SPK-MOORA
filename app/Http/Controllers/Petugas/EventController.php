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
        // Logic to show event details, list of donors examined in this event, etc.
    }
}
