@extends('layouts.app')

@section('title', 'Buat Room')
@section('width', 'max-w-3xl')

@php
    $max = \App\Services\DraftService::POOL_SIZE;
@endphp

@section('content')
    <div class="space-y-6">
        <div>
            <a href="{{ route('admin.rooms.index') }}" class="-ml-1 inline-flex min-h-11 items-center gap-1 text-sm font-semibold text-navy-600 hover:text-navy-900">
                <x-icon name="back" /> Semua room
            </a>
            <h1 class="mt-2 text-2xl font-bold">Buat room kelas</h1>
        </div>

        <form method="POST" action="{{ route('admin.rooms.store') }}" class="group/room space-y-6"
            data-controller="room" data-room-max-value="{{ $max }}" data-action="change->room#update input->room#update">
            @csrf

            <x-card>
                <x-input name="name" label="Nama room" :value="old('name')" placeholder="Nama kelas atau sesi" maxlength="80" autocomplete="off" />
            </x-card>

            @include('challenges.partials.room-fields')

            <div class="flex flex-col gap-4 rounded-xl bg-navy-900 px-5 py-4 text-white sm:flex-row sm:items-center sm:justify-between">
                <p class="min-w-0 text-sm font-semibold break-words" aria-live="polite" data-room-target="summary">Room siap dibuat.</p>
                <div class="flex shrink-0 flex-wrap gap-2">
                    <a href="{{ route('admin.rooms.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg px-4 text-sm font-semibold text-navy-100 transition-colors hover:bg-navy-800 hover:text-white">Batal</a>
                    <x-button type="submit" data-room-target="submit">Buat room</x-button>
                </div>
            </div>
        </form>
    </div>
@endsection
