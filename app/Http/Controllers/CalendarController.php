<?php

namespace App\Http\Controllers;

use App\Models\CalendarEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index()
    {
        // Ambil data catatan milik guru yang sedang login
        $events = CalendarEvent::where('user_id', Auth::id())->get()->map(function($e) {
            return [
                'id' => $e->id,
                'title' => $e->title,
                'start' => $e->date,
                'color' => $e->color
            ];
        });

        return view('calendar.index', compact('events'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'color' => 'required|string',
        ]);

        CalendarEvent::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'date' => $request->date,
            'color' => $request->color,
        ]);

        return redirect()->route('calendar.index')->with('success', 'Catatan kalender berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $event = CalendarEvent::where('user_id', Auth::id())->findOrFail($id);
        $event->delete();

        return redirect()->route('calendar.index')->with('success', 'Catatan berhasil dihapus!');
    }
}