<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category', 'Semua');
        $status = $request->query('status', 'ALL');
        $search = $request->query('q');

        // Acara yang diarsipkan tidak tampil di katalog.
        $query = Event::active();

        if ($category && $category !== 'Semua') {
            $query->where('category', $category);
        }

        if ($status && $status !== 'ALL') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $events = $query->orderBy('event_date', 'asc')->get();

        $categories = [
            'Semua',
            'Olahraga & Sehat',
            'Anak & Keluarga',
            'Kuliner & Lifestyle',
            'Komunitas & Seni'
        ];

        return view('home', compact('events', 'categories', 'category', 'status', 'search'));
    }
}

