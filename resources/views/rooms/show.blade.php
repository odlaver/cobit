@extends('layouts.app')

@section('title', $room->name ?? 'Room ' . $room->code)
@section('width', 'max-w-3xl')

@if ($room->isOpen())
    @push('head')
        <meta name="turbo-refresh-method" content="morph">
        <meta name="turbo-refresh-scroll" content="preserve">
    @endpush
@endif

@php
    $lastOpponent = $lastDuel ? ((int) $lastDuel->player1_id === (int) $user->id ? $lastDuel->player2 : $lastDuel->player1) : null;
    $lastVerdict = match (true) {
        ! $lastDuel || $lastDuel->status !== \App\Models\Duel::STATUS_FINISHED => null,
        $lastDuel->winner_id === null => 'seri',
        (int) $lastDuel->winner_id === (int) $user->id => 'menang',
        default => 'kalah',
    };
@endphp

@section('content')
    <div class="space-y-6" @if ($room->isOpen()) data-controller="autorefresh" @endif>
        <div>
            <a href="{{ route('challenges.index') }}" class="-ml-1 inline-flex min-h-11 items-center gap-1 text-sm font-semibold text-navy-600 hover:text-navy-900">
                <x-icon name="back" /> Kembali ke Tantangan
            </a>
            <h1 class="mt-2 text-2xl font-bold break-words">{{ $room->name ?? 'Room ' . $room->code }}</h1>
            <p class="mt-1 text-sm text-navy-600">{{ $room->roomLabel() }} · {{ $room->host->name }}</p>
        </div>

        <section class="rounded-xl bg-navy-900 px-6 py-5 text-white">
            <p class="text-lg font-bold">{{ $room->isOpen() ? 'Menunggu asdos memasangkan duel' : 'Room sudah ditutup' }}</p>
            @if ($room->isOpen())
                <p class="mt-1 text-sm text-navy-200">Duel terbuka otomatis saat kamu dipasangkan.</p>
            @endif
            <p class="mt-4 text-sm text-navy-100 tabular-nums">Menang {{ $record['win'] }} · Seri {{ $record['draw'] }} · Kalah {{ $record['lose'] }}</p>
        </section>

        @if ($lastVerdict)
            <x-card class="flex flex-wrap items-center justify-between gap-3">
                <p class="min-w-0 text-sm break-words">
                    Duel terakhir melawan <span class="font-semibold">{{ $lastOpponent->name }}</span>: <span class="font-semibold">{{ $lastVerdict }}</span>
                </p>
                <x-button variant="secondary" :href="route('duels.result', $lastDuel)">Lihat hasil</x-button>
            </x-card>
        @endif

        <x-card :title="'Peserta (' . $members->count() . ')'">
            <ul class="grid gap-2 sm:grid-cols-2">
                @foreach ($members as $member)
                    <li class="flex min-w-0 items-center gap-3 rounded-lg border border-navy-100 px-3 py-2">
                        <x-avatar :user="$member" size="sm" :presence="$member->presence(in_array($member->id, $busy, true))" />
                        <span class="min-w-0 truncate text-sm font-semibold">{{ $member->name }}</span>
                        @if ($member->is($user))
                            <x-badge tone="dark" class="ml-auto shrink-0">kamu</x-badge>
                        @endif
                    </li>
                @endforeach
            </ul>
        </x-card>

        <form method="POST" action="{{ route('rooms.leave', $room) }}" onsubmit="return confirm(@js('Keluar dari room ini?'))">
            @csrf
            <x-button variant="ghost">Keluar dari room</x-button>
        </form>
    </div>
@endsection
