<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        // Ambil semua event untuk ditampilkan di halaman awal
        $events = Event::all();

        return view('welcome', compact('events'));
    }
}
