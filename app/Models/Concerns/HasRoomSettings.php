<?php

namespace App\Models\Concerns;

use App\Models\Course;
use App\Models\Duel;
use App\Services\DraftService;
use Illuminate\Support\Collection;

// Matkul pilihan dan jumlah ronde
trait HasRoomSettings
{
    public static function roomCourses(iterable $items): Collection
    {
        $ids = collect($items)->pluck('course_ids')->flatten()->filter()->unique();

        return $ids->isEmpty()
            ? collect()
            : Course::query()->whereIn('id', $ids)->get(['id', 'code', 'name'])->keyBy('id');
    }

    public function roundCount(): int
    {
        return $this->rounds ?: Duel::DEFAULT_ROUNDS;
    }

    public function roomLabel(?Collection $courses = null): string
    {
        $rounds = $this->roundCount() === 1 ? '1 ronde' : 'Best of '.$this->roundCount();

        if (empty($this->course_ids)) {
            return DraftService::POOL_SIZE.' matkul acak · '.$rounds;
        }

        $courses ??= static::roomCourses([$this]);
        $names = collect($this->course_ids)->map(fn ($id) => $courses->get($id)?->name)->filter()->values();
        $extra = $names->count() > 2 ? ' +'.($names->count() - 2) : '';

        return $names->take(2)->join(', ').$extra.' · '.$rounds;
    }
}
