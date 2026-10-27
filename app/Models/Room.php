<?php

namespace App\Models;

use App\Models\Concerns\HasRoomSettings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasRoomSettings;

    public const STATUS_OPEN = 'open';
    public const STATUS_CLOSED = 'closed';

    // Tanpa huruf yang mirip angka
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    private const CODE_LENGTH = 6;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'course_ids' => 'array',
            'rounds' => 'integer',
            'closed_at' => 'datetime',
        ];
    }

    public static function newCode(): string
    {
        do {
            $code = collect(range(1, self::CODE_LENGTH))
                ->map(fn () => self::ALPHABET[random_int(0, strlen(self::ALPHABET) - 1)])
                ->implode('');
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public function host(): BelongsTo
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'room_members')->withTimestamps();
    }

    public function duels(): HasMany
    {
        return $this->hasMany(Duel::class);
    }

    public function isOpen(): bool
    {
        return $this->status === self::STATUS_OPEN;
    }

    public function hasMember(User $user): bool
    {
        return $this->members()->whereKey($user->id)->exists();
    }
}
