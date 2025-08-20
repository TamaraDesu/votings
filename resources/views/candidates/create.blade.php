@extends('layouts.app') @section('content')
<div class="max-w-xl mx-auto mt-10 p-6 bg-white rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Tambah Candidate untuk Event:
        {{ $event->title }}</h2>

    @if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
        {{ session('success') }}
    </div>
    @endif

    <form
        action="{{ route('candidates.store', $event) }}"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-4">
        @csrf

        <div>
            <label class="block mb-1 font-medium">Nama Candidate</label>
            <input
                type="text"
                name="name"
                class="w-full border rounded px-3 py-2"
                required="required">
        </div>

        <div>
            <label class="block mb-1 font-medium">Foto Candidate</label>
            <input type="file" name="photo" class="w-full" required="required">
        </div>

        <div>
            <label class="block mb-1 font-medium">Bio</label>
            <textarea name="bio" class="w-full border rounded px-3 py-2" rows="4"></textarea>
        </div>

        <button
            type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Tambah Candidate</button>
    </form>
</div>
@endsection