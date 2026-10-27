<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesRoomSettings;
use App\Http\Controllers\Controller;
use App\Models\Duel;
use App\Models\Room;
use App\Services\DraftService;
use App\Services\RoomService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    use HandlesRoomSettings;

    public function __construct(private RoomService $rooms) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $rooms = Room::query()
            ->when(! $user->isAdmin(), fn ($query) => $query->where('host_id', $user->id))
            ->with('host:id,name')
            ->withCount('members')
            ->orderByRaw("case status when 'open' then 0 else 1 end")
            ->latest()
            ->paginate(12);

        return view('admin.rooms.index', [
            'rooms' => $rooms,
            'courses' => Room::roomCourses($rooms->items()),
        ]);
    }

    public function create(): View
    {
        return view('admin.rooms.create', $this->roomForm());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['nullable', 'string', 'max:80']] + $this->roomRules(), $this->roomMessages());
        $courseIds = $this->roomCourseIds($data);

        if (! $this->roomCoursesReady($courseIds)) {
            return back()->withInput()->with('error', $courseIds === null
                ? 'Matkul siap duel kurang dari '.DraftService::POOL_SIZE.'. Pilih matkul sendiri.'
                : 'Ada matkul yang belum punya minimal '.DraftService::MIN_QUESTIONS.' soal aktif.');
        }

        $room = Room::create([
            'host_id' => $request->user()->id,
            'code' => Room::newCode(),
            'name' => $data['name'] ?? null,
            'course_ids' => $courseIds,
            'rounds' => (int) ($data['rounds'] ?? Duel::DEFAULT_ROUNDS),
            'status' => Room::STATUS_OPEN,
        ]);

        return redirect()->route('admin.rooms.show', $room)->with('success', 'Room dibuat dengan kode '.$room->code.'.');
    }

    public function show(Request $request, Room $room): View
    {
        $this->authorizeHost($request, $room);

        $busy = Duel::busyPlayerIds();
        $standings = $this->rooms->standings($room);
        $members = $room->members()->get()
            ->sortByDesc(fn ($member) => [$standings->get($member->id)['win'] ?? 0, $standings->get($member->id)['draw'] ?? 0])
            ->values();

        return view('admin.rooms.show', [
            'room' => $room,
            'members' => $members,
            'busy' => $busy,
            'standings' => $standings,
            'idle' => $members->filter(fn ($member) => $member->isMahasiswa() && ! in_array($member->id, $busy, true))->count(),
            'duels' => $room->duels()->with(['player1:id,name', 'player2:id,name'])->latest('id')->limit(30)->get(),
        ]);
    }

    public function pair(Request $request, Room $room): RedirectResponse
    {
        $this->authorizeHost($request, $room);

        try {
            $count = $this->rooms->pair($room);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $count.' duel dimulai.');
    }

    public function close(Request $request, Room $room): RedirectResponse
    {
        $this->authorizeHost($request, $room);

        $room->update(['status' => Room::STATUS_CLOSED, 'closed_at' => now()]);

        return back()->with('success', 'Room ditutup.');
    }

    // Hanya pembuat room atau admin
    private function authorizeHost(Request $request, Room $room): void
    {
        abort_unless((int) $room->host_id === (int) $request->user()->id || $request->user()->isAdmin(), 403);
    }
}
