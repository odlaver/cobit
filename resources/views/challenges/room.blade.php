@extends('layouts.app')

@section('title', 'Atur Room')
@section('width', 'max-w-3xl')

@php
    $max = \App\Services\DraftService::POOL_SIZE;
    $blocked = $busy || $pending;
@endphp

@section('content')
    <div class="space-y-6" data-controller="presence">
        <div>
            <a href="{{ route('challenges.opponents') }}" class="-ml-1 inline-flex min-h-11 items-center gap-1 text-sm font-semibold text-navy-600 hover:text-navy-900">
                <x-icon name="back" /> Kembali ke Cari lawan
            </a>
            <h1 class="mt-2 text-2xl font-bold">Atur room duel</h1>
            <div class="mt-3 flex min-w-0 items-center gap-3">
                <x-avatar :user="$opponent" size="sm" :presence="$opponent->presence($busy)" />
                <p class="min-w-0 text-sm text-navy-700">
                    Melawan <span class="font-semibold text-navy-900">{{ $opponent->name }}</span>
                    <span class="text-navy-500">· <x-presence :user="$opponent" :state="$opponent->presence($busy)" class="align-middle" /></span>
                </p>
            </div>
        </div>

        @if ($blocked)
            <p role="status" class="rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                {{ $busy ? $opponent->name . ' sedang berduel.' : 'Masih ada tantangan yang menunggu jawaban dengan ' . $opponent->name . '.' }}
            </p>
        @endif

        <form method="POST" action="{{ route('challenges.store') }}" class="group/room space-y-6"
            data-controller="room" data-room-max-value="{{ $max }}" data-action="change->room#update input->room#update">
            @csrf
            <input type="hidden" name="opponent_id" value="{{ $opponent->id }}">
            <input type="hidden" name="from_room" value="1">

            @include('challenges.partials.room-fields')

            <div class="flex flex-col gap-4 rounded-xl bg-navy-900 px-5 py-4 text-white sm:flex-row sm:items-center sm:justify-between">
                <p class="min-w-0 text-sm font-semibold break-words" aria-live="polite" data-room-target="summary">Room siap dikirim.</p>
                <div class="flex shrink-0 flex-wrap gap-2">
                    <a href="{{ route('challenges.opponents') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg px-4 text-sm font-semibold text-navy-100 transition-colors hover:bg-navy-800 hover:text-white">Batal</a>
                    <x-button type="submit" data-room-target="submit" :disabled="$blocked">Kirim tantangan</x-button>
                </div>
            </div>
        </form>
    </div>
@endsection
