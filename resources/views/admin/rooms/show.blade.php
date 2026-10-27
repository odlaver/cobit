@extends('layouts.app')

@section('title', $room->name ?? 'Room ' . $room->code)

@if ($room->isOpen())
    @push('head')
        <meta name="turbo-refresh-method" content="morph">
        <meta name="turbo-refresh-scroll" content="preserve">
    @endpush
@endif

@php
    $dueling = $members->filter(fn ($member) => in_array($member->id, $busy, true))->count();
@endphp

@section('content')
    <div class="space-y-6" @if ($room->isOpen()) data-controller="autorefresh" @endif>
        <div>
            <a href="{{ route('admin.rooms.index') }}" class="-ml-1 inline-flex min-h-11 items-center gap-1 text-sm font-semibold text-navy-600 hover:text-navy-900">
                <x-icon name="back" /> Semua room
            </a>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h1 class="min-w-0 text-2xl font-bold break-words text-navy-900">{{ $room->name ?? 'Room ' . $room->code }}</h1>
                <x-badge :tone="$room->isOpen() ? 'success' : 'neutral'">{{ $room->isOpen() ? 'Buka' : 'Ditutup' }}</x-badge>
            </div>
            <p class="mt-1 text-sm text-navy-600">{{ $room->roomLabel() }}</p>
        </div>

        <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_minmax(0,1.3fr)]">
            {{-- Kode untuk dibagikan ke kelas --}}
            <section class="rounded-xl bg-navy-900 p-6 text-white">
                <p class="text-sm font-semibold text-navy-200">Kode room</p>
                <p class="mt-2 font-mono text-5xl font-extrabold tracking-[0.15em] break-all text-cyan-400 select-all sm:text-6xl">{{ $room->code }}</p>
                <p class="mt-3 text-sm text-navy-200">Dimasukkan di Tantangan › Gabung room.</p>
            </section>

            <x-card>
                <dl class="grid grid-cols-3 gap-3 text-center">
                    @foreach ([['Peserta', $members->count()], ['Berduel', $dueling], ['Menunggu', $idle]] as [$label, $value])
                        <div class="rounded-lg bg-navy-50 px-2 py-3">
                            <dt class="text-xs font-semibold text-navy-600">{{ $label }}</dt>
                            <dd class="mt-1 text-2xl font-bold tabular-nums text-navy-900">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>

                @if ($room->isOpen())
                    <div class="mt-5 flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('admin.rooms.pair', $room) }}" class="min-w-40 flex-1">
                            @csrf
                            <x-button class="w-full" :disabled="$idle < 2">Pasangkan peserta</x-button>
                        </form>
                        <form method="POST" action="{{ route('admin.rooms.close', $room) }}" onsubmit="return confirm(@js('Tutup room ini? Mahasiswa tidak bisa bergabung lagi.'))">
                            @csrf
                            <x-button variant="secondary">Tutup room</x-button>
                        </form>
                    </div>
                    @if ($idle % 2 === 1 && $idle > 1)
                        <p class="mt-3 text-xs text-navy-600">Jumlah yang menunggu ganjil, satu peserta ikut babak berikutnya.</p>
                    @endif
                @endif
            </x-card>
        </div>

        <div class="grid gap-6 lg:grid-cols-2 [&>*]:min-w-0">
            <x-card :title="'Peserta (' . $members->count() . ')'">
                @if ($members->isEmpty())
                    <p class="rounded-xl border border-dashed border-navy-200 px-5 py-6 text-center text-sm text-navy-600">Belum ada yang bergabung.</p>
                @else
                    <ul class="divide-y divide-navy-50">
                        @foreach ($members as $member)
                            @php
                                $record = $standings->get($member->id, ['win' => 0, 'draw' => 0, 'lose' => 0]);
                                $inDuel = in_array($member->id, $busy, true);
                            @endphp
                            <li class="flex items-center justify-between gap-3 py-3">
                                <span class="flex min-w-0 items-center gap-3">
                                    <x-avatar :user="$member" size="sm" :presence="$member->presence($inDuel)" />
                                    <span class="min-w-0">
                                        <span class="block truncate font-semibold">{{ $member->name }}</span>
                                        <span class="block text-xs text-navy-600 tabular-nums">Menang {{ $record['win'] }} · Seri {{ $record['draw'] }} · Kalah {{ $record['lose'] }}</span>
                                    </span>
                                </span>
                                <x-badge :tone="$inDuel ? 'warning' : 'neutral'" class="shrink-0">{{ $inDuel ? 'Berduel' : 'Menunggu' }}</x-badge>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>

            <x-card title="Duel">
                @if ($duels->isEmpty())
                    <p class="rounded-xl border border-dashed border-navy-200 px-5 py-6 text-center text-sm text-navy-600">Belum ada duel.</p>
                @else
                    <ul class="divide-y divide-navy-50">
                        @foreach ($duels as $duel)
                            @php
                                [$verdict, $tone] = match (true) {
                                    $duel->status !== \App\Models\Duel::STATUS_FINISHED => ['Berjalan', 'warning'],
                                    $duel->winner_id === null => ['Seri', 'neutral'],
                                    default => [((int) $duel->winner_id === (int) $duel->player1_id ? $duel->player1->name : $duel->player2->name) . ' menang', 'brand'],
                                };
                            @endphp
                            <li class="flex flex-wrap items-center justify-between gap-2 py-3 text-sm">
                                <span class="min-w-0 break-words">
                                    <span class="font-semibold">{{ $duel->player1->name }}</span>
                                    <span class="text-navy-500">vs</span>
                                    <span class="font-semibold">{{ $duel->player2->name }}</span>
                                </span>
                                <x-badge :tone="$tone">{{ $verdict }}</x-badge>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>
        </div>
    </div>
@endsection
