<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Challenge;
use App\Models\Course;
use App\Models\Duel;
use App\Services\DraftService;
use Illuminate\Validation\Rule;

// Form dan validasi matkul serta jumlah ronde
trait HandlesRoomSettings
{
    protected function roomForm(array $selected = [], ?int $rounds = null): array
    {
        $courses = Course::query()->eligible()->orderBy('semester')->orderBy('name')->get(['id', 'code', 'name', 'semester']);
        $selected = array_map('intval', old('course_ids', $selected));
        $canRandom = $courses->count() >= DraftService::POOL_SIZE;

        return [
            'courses' => $courses,
            'canRandom' => $canRandom,
            'mode' => old('mode', $selected === [] && $canRandom ? 'acak' : 'pilih'),
            'selected' => $selected,
            'rounds' => (int) old('rounds', $rounds ?? Duel::DEFAULT_ROUNDS),
        ];
    }

    protected function roomRules(): array
    {
        return [
            'mode' => ['nullable', Rule::in(['acak', 'pilih'])],
            'course_ids' => ['exclude_unless:mode,pilih', 'required', 'array', 'min:1', 'max:'.DraftService::POOL_SIZE],
            'course_ids.*' => ['integer', 'distinct'],
            'rounds' => ['nullable', 'integer', Rule::in(Challenge::ROUND_OPTIONS)],
        ];
    }

    protected function roomMessages(): array
    {
        return [
            'course_ids.required' => 'Pilih minimal 1 matkul untuk room ini.',
            'course_ids.min' => 'Pilih minimal 1 matkul untuk room ini.',
            'course_ids.max' => 'Room berisi maksimal '.DraftService::POOL_SIZE.' matkul.',
        ];
    }

    // Null berarti matkul diacak
    protected function roomCourseIds(array $data): ?array
    {
        return isset($data['course_ids'])
            ? collect($data['course_ids'])->map(fn ($id) => (int) $id)->unique()->sort()->values()->all()
            : null;
    }

    protected function roomCoursesReady(?array $courseIds): bool
    {
        if ($courseIds === null) {
            return Course::query()->eligible()->count() >= DraftService::POOL_SIZE;
        }

        return Course::query()->eligible()->whereIn('id', $courseIds)->count() === count($courseIds);
    }
}
