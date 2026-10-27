<?php

namespace App\Http\Controllers;

use App\Models\Duel;
use App\Models\Room;
use App\Models\User;
use App\Services\RoomService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function __construct(private RoomService $rooms) {}

    public function index(Request $request): View
    {
        return view('rooms.index', ['current' => $this->currentRoom($request->user())]);
    }

    public function join(Request $request): RedirectResponse
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:12']], ['code.required' => 'Masukkan kode room.']);
        $room = Room::query()->where('code', strtoupper(preg_replace('/\s+/', '', $data['code'])))->first();

        if (! $room || ! $room->isOpen()) {
            return back()->withInput()->withErrors(['code' => 'Room dengan kode itu tidak ada atau sudah ditutup.']);
        }

        $user = $request->user();

        // Satu room terbuka per mahasiswa
        DB::table('room_members')
            ->where('user_id', $user->id)
            ->where('room_id', '!=', $room->id)
            ->whereIn('room_id', Room::query()->where('status', Room::STATUS_OPEN)->select('id'))
            ->delete();

        $room->members()->syncWithoutDetaching([$user->id]);

        return redirect()->route('rooms.show', $room)->with('success', 'Kamu bergabung ke room.');
    }

    public function show(Request $request, Room $room): View|RedirectResponse
    {
        $user = $request->user();

        if (! $room->hasMember($user)) {
            return redirect()->route('rooms.index')->with('error', 'Kamu belum bergabung ke room itu.');
        }

        $lastDuel = $room->duels()
            ->where(fn ($query) => $query->where('player1_id', $user->id)->orWhere('player2_id', $user->id))
            ->with(['player1:id,name', 'player2:id,name'])
            ->latest('id')
            ->first();

        return view('rooms.show', [
            'room' => $room->load('host:id,name'),
            'user' => $user,
            'members' => $room->members()->orderBy('room_members.created_at')->get(),
            'busy' => Duel::busyPlayerIds(),
            'lastDuel' => $lastDuel,
            'record' => $this->rooms->standings($room)->get($user->id, ['win' => 0, 'draw' => 0, 'lose' => 0]),
        ]);
    }

    public function leave(Request $request, Room $room): RedirectResponse
    {
        $room->members()->detach($request->user()->id);

        return redirect()->route('rooms.index')->with('success', 'Kamu keluar dari room.');
    }

    private function currentRoom(User $user): ?Room
    {
        return Room::query()
            ->where('status', Room::STATUS_OPEN)
            ->whereHas('members', fn ($query) => $query->whereKey($user->id))
            ->with('host:id,name')
            ->latest()
            ->first();
    }
}
