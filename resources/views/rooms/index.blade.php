@extends('layouts.app')

@section('title', 'Gabung Room')
@section('width', 'max-w-xl')

@section('content')
    <div class="space-y-6">
        <div>
            <a href="{{ route('challenges.index') }}" class="-ml-1 inline-flex min-h-11 items-center gap-1 text-sm font-semibold text-navy-600 hover:text-navy-900">
                <x-icon name="back" /> Kembali ke Tantangan
            </a>
            <h1 class="mt-2 text-2xl font-bold">Gabung room</h1>
        </div>

        @if ($current)
            <x-card class="flex flex-wrap items-center justify-between gap-3">
                <span class="min-w-0">
                    <span class="block text-sm text-navy-600">Kamu di room</span>
                    <span class="block truncate font-bold text-navy-900">{{ $current->name ?? 'Room ' . $current->code }}</span>
                </span>
                <x-button :href="route('rooms.show', $current)">Buka lobi</x-button>
            </x-card>
        @endif

        <x-card>
            <form method="POST" action="{{ route('rooms.join') }}" class="flex flex-wrap items-end gap-3">
                @csrf
                <div class="min-w-0 flex-1 basis-48">
                    <x-input name="code" label="Kode room" :value="old('code')" maxlength="12" autocomplete="off" autocapitalize="characters" spellcheck="false" required autofocus class="font-mono tracking-widest uppercase" />
                </div>
                <x-button type="submit">Gabung</x-button>
            </form>
        </x-card>
    </div>
@endsection
