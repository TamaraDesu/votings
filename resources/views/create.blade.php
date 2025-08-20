@extends('layouts.app')

@section('content')
<div class="container mx-auto max-w-lg bg-white p-6 rounded shadow mt-6">
    <h1 class="text-2xl font-bold mb-4">Tambah Event</h1>

    <form action="{{ route('events.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold mb-2">Judul</label>
            <input type="text" name="title" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Deskripsi</label>
            <textarea name="description" class="w-full border px-3 py-2 rounded" rows="4" required></textarea>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Status</label>
            <select name="status" class="w-full border px-3 py-2 rounded" required>
                <option value="active">Aktif</option>
                <option value="inactive">Non-Aktif</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Start Voting</label>
            <input type="datetime-local" name="start_voting" class="w-full border px-3 py-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">End Voting</label>
            <input type="datetime-local" name="end_voting" class="w-full border px-3 py-2 rounded" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('dashboard') }}" class="ml-2 text-gray-600">Batal</a>
    </form>
</div>
@endsection
