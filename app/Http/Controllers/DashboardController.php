<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil semua data event
        $events = Event::all();

        // Kirim ke view
        return view('dashboard', compact('events'));
    }
}
