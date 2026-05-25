<?php

namespace App\Http\Controllers;

use App\Models\CalendarEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            // Admin melihat SEMUA catatan dari SEMUA guru
            $events = CalendarEvent::with('user')->get()->map(function($e) {
                $isMine = $e->user_id === Auth::id();
                $teacherName = $e->user->name ?? 'Unknown';
                
                return [
                    'id' => $e->id,
                    'title' => $isMine ? '[SAYA] ' . $e->title : '[' . $teacherName . '] ' . $e->title,
                    'start' => $e->date,
                    'color' => $isMine ? '#e74a3b' : '#36b9cc', // Merah untuk Admin, Biru untuk Guru
                    'is_mine' => $isMine
                ];
            });
        } else {
            // Guru hanya melihat catatannya sendiri DAN catatan dari Admin (Global)
            $events = CalendarEvent::where('user_id', Auth::id())
                ->orWhereHas('user', function($query) {
                    $query->where('role', 'admin');
                })
                ->get()
                ->map(function($e) {
                    $isAdminEvent = $e->user->role === 'admin';
                    return [
                        'id' => $e->id,
                        'title' => $isAdminEvent ? '[PENGUMUMAN] ' . $e->title : $e->title,
                        'start' => $e->date,
                        'color' => $isAdminEvent ? '#e74a3b' : $e->color,
                        'is_mine' => $e->user_id === Auth::id()
                    ];
                });
        }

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
        // Admin bisa menghapus catatan siapa saja. Guru hanya catatannya sendiri.
        if (Auth::user()->role === 'admin') {
            $event = CalendarEvent::findOrFail($id);
        } else {
            $event = CalendarEvent::where('user_id', Auth::id())->findOrFail($id);
        }
        
        $event->delete();

        return redirect()->route('calendar.index')->with('success', 'Catatan berhasil dihapus!');
    }
}