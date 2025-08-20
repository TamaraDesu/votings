@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>

    <a href="{{ route('events.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah Event</a>

    <div class="mt-6 bg-white shadow rounded-lg p-4">
        <h2 class="text-xl font-semibold mb-4">Daftar Event</h2>

        @if($events->count())
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border px-4 py-2">Judul</th>
                        <th class="border px-4 py-2">Deskripsi</th>
                        <th class="border px-4 py-2">Status</th>
                        <th class="border px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $event)
                        <tr>
                            <td class="border px-4 py-2">{{ $event->title }}</td>
                            <td class="border px-4 py-2">{{ Str::limit($event->description, 50) }}</td>
                            <td class="border px-4 py-2">
                                {{ $event->status == 'active' ? 'Aktif' : 'Non-Aktif' }}
                            </td>
                            <td class="border px-4 py-2">
                                <a href="{{ route('events.edit', $event->id) }}" class="text-blue-500">Edit</a> |
                                <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500" onclick="return confirm('Yakin hapus event?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4">
                {{ $events->links() }}
            </div>
        @else
            <p>Tidak ada event.</p>
        @endif
    </div>
</div>
@endsection
