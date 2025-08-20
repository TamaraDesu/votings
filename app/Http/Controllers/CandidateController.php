<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    // Form create candidate untuk event tertentu
    public function create(Event $event)
    {
        return view('candidates.create', compact('event'));
    }

    // Simpan candidate baru untuk event tertentu
    public function store(Request $request, Event $event)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bio' => 'nullable|string',
        ]);

        $path = $request->file('photo')->store('candidates', 'public');

        $event->candidates()->create([
            'name' => $request->name,
            'photo' => $path,
            'bio' => $request->bio,
        ]);

        return redirect()->back()->with('success', 'Candidate berhasil ditambahkan!');
    }

    // Hapus candidate
    public function destroy(Candidate $candidate)
    {
        if ($candidate->photo) {
            Storage::disk('public')->delete($candidate->photo);
        }

        $candidate->delete();

        return redirect()->back()->with('success', 'Candidate berhasil dihapus!');
    }
}