@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Halo, {{ auth()->user()->name }}!</h1>
            <p class="mt-1 text-sm text-navy-600">Kamu di tier {{ auth()->user()->tier }} dengan {{ auth()->user()->points }} poin.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-button variant="secondary" :href="route('challenges.index')">Tantangan masuk</x-button>
            <x-button variant="secondary" :href="route('rooms.index')">Gabung room</x-button>
            <x-button :href="route('challenges.opponents')">Cari lawan</x-button>
        </div>
    </div>

    {{-- Dimuat ulang saat daftar online berubah --}}
    <section class="mb-8" data-controller="presence" data-presence-frame-value="online-now">
        <turbo-frame id="online-now" target="_top" data-src="{{ route('online') }}">
            <x-online-now :user="auth()->user()" />
        </turbo-frame>
    </section>

    <section>
        <div class="mb-2 flex items-center justify-between gap-4">
            <h2 class="text-lg font-bold">Statistik duel</h2>
            <a href="{{ route('duels.index') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-ungu-600 underline-offset-2 hover:underline">Riwayat duel</a>
        </div>
        <x-duel-stats :user="auth()->user()" />
    </section>
@endsection
