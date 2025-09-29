<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::withCount('petugas')->latest()->paginate(10);
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(StoreEventRequest $request)
    {
        Event::create($request->validated());
        return redirect()->route('admin.events.index')->with('success', 'Event baru berhasil ditambahkan.');
    }

    public function show(Event $event)
    {
        $event->load('petugas');
        $all_petugas = User::where('role', 'petugas')->where('status', 'active')->get();
        return view('admin.events.show', compact('event', 'all_petugas'));
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        $event->update($request->validated());
        return redirect()->route('admin.events.index')->with('success', 'Data event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus.');
    }

    public function assignPetugas(Request $request, Event $event)
    {
        $request->validate([
            'petugas_ids' => 'nullable|array',
            'petugas_ids.*' => 'exists:users,id',
        ]);

        $event->petugas()->sync($request->input('petugas_ids', []));

        return redirect()->route('admin.events.show', $event)->with('success', 'Petugas untuk event ini berhasil diperbarui.');
    }
}