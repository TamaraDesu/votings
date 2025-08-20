@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6 text-center">Daftar Event Voting</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($events as $event)
            <div class="bg-white shadow rounded-lg p-4">
                <h2 class="text-xl font-semibold">{{ $event->title }}</h2>
                <p class="text-gray-600">{{ $event->description }}</p>
                <p class="text-sm text-gray-500">
                    Mulai: {{ $event->start_time }} <br>
                    Selesai: {{ $event->end_time }}
                </p>
            </div>
        @empty
            <p class="text-gray-500">Belum ada event tersedia.</p>
        @endforelse
    </div>
</div>
@endsection
