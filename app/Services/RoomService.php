<?php

namespace App\Services;

use App\Models\Challenge;
use App\Models\Duel;
use App\Models\Room;
use App\Models\User;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RoomService
{
    public function __construct(private DraftService $draft) {}

    // Peserta yang tidak sedang berduel
    public function idleMembers(Room $room): Collection
    {
        $busy = Duel::busyPlayerIds();

        return $room->members()->mahasiswa()->get()->reject(fn (User $user) => in_array($user->id, $busy, true))->values();
    }

    public function pair(Room $room): int
    {
        return DB::transaction(function () use ($room) {
            $room = Room::query()->whereKey($room->id)->lockForUpdate()->firstOrFail();

            if (! $room->isOpen()) {
                throw new DomainException('Room sudah ditutup.');
            }

            $memberIds = $room->members()->mahasiswa()->pluck('users.id')->map(fn ($id) => (int) $id)->all();
            User::query()->whereKey($memberIds)->orderBy('id')->lockForUpdate()->get();

            $idle = $this->idleMembers($room)->pluck('id')->map(fn ($id) => (int) $id)->shuffle()->values();

            if ($idle->count() < 2) {
                throw new DomainException('Butuh minimal 2 peserta yang sedang tidak berduel.');
            }

            $pairs = $this->pairsFor($room, $idle->all());

            foreach ($pairs as [$a, $b]) {
                $this->draft->startDuel($a, $b, $room->course_ids, $room->roundCount(), ['room_id' => $room->id]);

                Challenge::query()
                    ->pending()
                    ->involving($a, $b)
                    ->update(['status' => Challenge::STATUS_EXPIRED, 'responded_at' => now()]);
            }

            return count($pairs);
        });
    }

    // Utamakan lawan yang belum pernah bertemu
    private function pairsFor(Room $room, array $players): array
    {
        $met = $room->duels()->get(['player1_id', 'player2_id'])
            ->map(fn (Duel $duel) => collect([(int) $duel->player1_id, (int) $duel->player2_id])->sort()->implode('-'))
            ->countBy();

        $pairs = [];

        while (count($players) >= 2) {
            $player = array_shift($players);
            $key = fn (int $other) => collect([$player, $other])->sort()->implode('-');
            $fewest = collect($players)->sortBy(fn (int $other) => $met->get($key($other), 0))->first();

            $players = array_values(array_diff($players, [$fewest]));
            $pairs[] = [$player, $fewest];
        }

        return $pairs;
    }

    // Rekap menang, seri, kalah per peserta
    public function standings(Room $room): Collection
    {
        $finished = $room->duels()->where('status', Duel::STATUS_FINISHED)->get(['player1_id', 'player2_id', 'winner_id']);

        return $finished->reduce(function (Collection $carry, Duel $duel) {
            foreach ($duel->playerIds() as $id) {
                $row = $carry->get($id, ['win' => 0, 'draw' => 0, 'lose' => 0]);
                $key = match (true) {
                    $duel->winner_id === null => 'draw',
                    (int) $duel->winner_id === $id => 'win',
                    default => 'lose',
                };
                $row[$key]++;
                $carry->put($id, $row);
            }

            return $carry;
        }, collect());
    }
}
