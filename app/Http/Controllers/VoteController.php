<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Http\Requests\StoreVoteRequest;
use App\Http\Requests\UpdateVoteRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\MemberController

class VoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVoteRequest $request, Vote $vote)
    {
        //
    }
    public function check_distance(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'candidate_id' => 'required|exists:candidates,id',
            'nik_or_kta' => 'required|string',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'selfie' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'number' => 'required|string|unique:votes,number',
            'email' => 'required|email|unique:votes,email',
        ]);

        // Cari member berdasarkan NIK atau KTA
        $member = Member::where('nik', $request->nik_or_kta)
            ->orWhere('kta', $request->nik_or_kta)
            ->first();

        if (!$member) {
            return response()->json([
                'message' => 'Member tidak ditemukan! Pastikan NIK/KTA benar.'
            ], 404);
        }

        $memberId = $member->id;
        $eventId = $request->event_id;

        // Cek apakah member sudah vote di event ini
        $existingVote = Vote::where('member_id', $memberId)
            ->where('event_id', $eventId)
            ->first();

        if ($existingVote) {
            return response()->json([
                'message' => 'Kamu sudah vote di event ini!'
            ], 400);
        }

        // Gabungkan lat & lng jadi string lokasi
        $location = $request->lat . ',' . $request->lng;

        // Upload selfie
        $selfiePath = $request->file('selfie')->store('selfies', 'public');

        // Simpan vote baru
        $vote = Vote::create([
            'member_id' => $memberId,
            'event_id' => $eventId,
            'candidate_id' => $request->candidate_id,
            'location' => $location,
            'selfie' => $selfiePath,
            'number' => $request->number,
            'email' => $request->email,
        ]);

        return response()->json([
            'message' => 'Vote berhasil!',
            'vote' => $vote
        ]);

        $userLat = $request->lat;
        $userLng = $request->lng;

        // Lokasi event
        $eventLat = 1.110930;
        $eventLng = 103.975957;

        $distance = $this->haversine($userLat, $userLng, $eventLat, $eventLng);
        return $distance <= 50;
        $message = "Terima kasih sudah berpartisipasi dalam voting!";
        $result = Mail::to("{{ $email }}")->send(new VoteMail($message));
    }

    private function haversine($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // meter

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $lat1 = deg2rad($lat1);
        $lat2 = deg2rad($lat2);

        $a = sin($dLat / 2) ** 2 +
            sin($dLon / 2) ** 2 * cos($lat1) * cos($lat2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vote $vote)
    {
        //
    }
    
}
