<x-card>
    <fieldset>
        <legend class="text-lg font-bold text-navy-900">Isi room</legend>
        <div class="mt-4 grid gap-3 sm:grid-cols-2">
            <label @class([
                'flex gap-3 rounded-xl border-2 p-4 transition-colors has-[:checked]:border-ungu-500 has-[:checked]:bg-ungu-50',
                'cursor-pointer border-navy-100 hover:border-navy-200' => $canRandom,
                'cursor-not-allowed border-slate-200 bg-slate-50' => ! $canRandom,
            ])>
                <input type="radio" id="mode-acak" name="mode" value="acak" class="mt-1 size-4 shrink-0" @checked($mode === 'acak') @disabled(! $canRandom)>
                <span class="min-w-0">
                    <span class="block font-semibold text-navy-900">Acak</span>
                    <span class="mt-0.5 block text-sm text-navy-600">
                        {{ $canRandom ? $max . ' matkul acak dengan ban dan pick.' : 'Matkul siap duel kurang dari ' . $max . '.' }}
                    </span>
                </span>
            </label>
            <label class="flex cursor-pointer gap-3 rounded-xl border-2 border-navy-100 p-4 transition-colors hover:border-navy-200 has-[:checked]:border-ungu-500 has-[:checked]:bg-ungu-50">
                <input type="radio" id="mode-pilih" name="mode" value="pilih" class="mt-1 size-4 shrink-0" @checked($mode === 'pilih')>
                <span class="min-w-0">
                    <span class="block font-semibold text-navy-900">Pilih matkul</span>
                    <span class="mt-0.5 block text-sm text-navy-600">1 sampai {{ $max }} matkul pilihanmu.</span>
                </span>
            </label>
        </div>
    </fieldset>
</x-card>

{{-- Daftar matkul, tersembunyi saat mode acak --}}
<x-card class="group-has-[#mode-acak:checked]/room:hidden">
    <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
        <h2 class="text-lg font-bold text-navy-900">Matkul yang siap duel</h2>
        <p class="text-sm text-navy-600" aria-live="polite"><span data-room-target="count">{{ count($selected) }}</span> dari maks {{ $max }} dipilih</p>
    </div>

    @if ($courses->isEmpty())
        <p class="mt-4 rounded-xl border border-dashed border-navy-200 px-5 py-6 text-center text-sm text-navy-600">
            Belum ada matkul dengan minimal {{ \App\Services\DraftService::MIN_QUESTIONS }} soal aktif.
        </p>
    @else
        <div class="mt-4">
            <label for="room-search" class="sr-only">Cari matkul</label>
            <input id="room-search" type="search" data-room-target="search" data-action="keydown.enter->room#ignore" placeholder="Cari kode atau nama matkul" autocomplete="off" class="field">
        </div>

        @error('course_ids')
            <p id="course_ids-error" class="mt-3 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div class="mt-4 space-y-5">
            @foreach ($courses->groupBy('semester') as $semester => $group)
                <fieldset data-room-target="group">
                    <legend class="text-xs font-bold uppercase tracking-wide text-navy-600">Semester {{ $semester }}</legend>
                    <div class="mt-2 grid gap-2 sm:grid-cols-2">
                        @foreach ($group as $course)
                            <label data-room-target="option" data-search="{{ mb_strtolower($course->code . ' ' . $course->name) }}"
                                class="flex min-h-11 cursor-pointer items-start gap-3 rounded-lg border border-navy-100 px-3 py-2.5 transition-colors hover:border-navy-200 has-[:checked]:border-ungu-500 has-[:checked]:bg-ungu-50 has-[:disabled]:cursor-not-allowed has-[:disabled]:opacity-60">
                                <input type="checkbox" name="course_ids[]" value="{{ $course->id }}" data-room-target="checkbox" data-name="{{ $course->name }}"
                                    class="mt-0.5 size-4 shrink-0" @checked(in_array($course->id, $selected, true))>
                                <span class="min-w-0 text-sm">
                                    <span class="font-bold text-cyan-800">{{ $course->code }}</span>
                                    <span class="block break-words text-navy-900">{{ $course->name }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
            <p data-room-target="empty" hidden class="rounded-xl border border-dashed border-navy-200 px-5 py-6 text-center text-sm text-navy-600">
                Tidak ada matkul yang cocok.
            </p>
        </div>
    @endif
</x-card>

<x-card>
    <fieldset>
        <legend class="text-lg font-bold text-navy-900">Jumlah ronde</legend>
        <div class="mt-4 grid gap-3 sm:grid-cols-2">
            @foreach ([1 => ['1 ronde', \App\Services\BattleService::QUESTIONS_PER_ROUND . ' soal.'], 3 => ['Best of 3', 'Menang 2 ronde lebih dulu.']] as $value => [$label, $hint])
                <label class="flex cursor-pointer gap-3 rounded-xl border-2 border-navy-100 p-4 transition-colors hover:border-navy-200 has-[:checked]:border-ungu-500 has-[:checked]:bg-ungu-50">
                    <input type="radio" name="rounds" value="{{ $value }}" class="mt-1 size-4 shrink-0" @checked($rounds === $value)>
                    <span class="min-w-0">
                        <span class="block font-semibold text-navy-900">{{ $label }}</span>
                        <span class="mt-0.5 block text-sm text-navy-600">{{ $hint }}</span>
                    </span>
                </label>
            @endforeach
        </div>
    </fieldset>
</x-card>
