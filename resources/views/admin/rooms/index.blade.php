@extends('layouts.app')

@section('title', 'Room Kelas')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-navy-900">Room kelas</h1>
            <p class="mt-1 text-sm text-navy-600">Mahasiswa gabung dengan kode, duel dipasangkan dari sini.</p>
        </div>
        <x-button :href="route('admin.rooms.create')"><x-icon name="plus" /> Buat room</x-button>
    </div>

    @if ($rooms->isEmpty())
        <x-card class="text-center text-sm text-navy-600">Belum ada room.</x-card>
    @else
        <ul class="grid gap-4 md:grid-cols-2">
            @foreach ($rooms as $room)
                <li class="min-w-0">
                    <a href="{{ route('admin.rooms.show', $room) }}" class="block h-full rounded-xl border border-navy-100 bg-white p-5 shadow-sm transition-colors hover:border-ungu-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-ungu-500">
                        <span class="flex items-start justify-between gap-3">
                            <span class="min-w-0">
                                <span class="block truncate font-bold text-navy-900">{{ $room->name ?? 'Room ' . $room->code }}</span>
                                <span class="mt-0.5 block text-sm break-words text-navy-600">{{ $room->roomLabel($courses) }}</span>
                            </span>
                            <x-badge :tone="$room->isOpen() ? 'success' : 'neutral'">{{ $room->isOpen() ? 'Buka' : 'Ditutup' }}</x-badge>
                        </span>
                        <span class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-navy-600">
                            <span class="font-mono text-base font-bold tracking-widest text-navy-900">{{ $room->code }}</span>
                            <span>{{ $room->members_count }} peserta</span>
                            @if (auth()->user()->isAdmin())
                                <span class="truncate">{{ $room->host->name }}</span>
                            @endif
                            <span>{{ $room->created_at->diffForHumans() }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="mt-4">{{ $rooms->links() }}</div>
    @endif
@endsection
