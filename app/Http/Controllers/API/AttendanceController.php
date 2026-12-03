<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceScan;
use App\Models\Devotee;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AttendanceController extends Controller
{
    // Repeat reads of the same pass within this many seconds (camera firing
    // several times on one QR) are not counted as a new scan.
    private const SCAN_DEBOUNCE_SECONDS = 5;

    // The event this login (token) was bound to on the login screen
    protected function currentEvent(Request $request): ?Event
    {
        $eventId = $request->user()->currentAccessToken()->event_id ?? null;

        return $eventId ? Event::where('id', $eventId)->where('status', 1)->first() : null;
    }

    protected function noEventResponse()
    {
        return response()->json([
            'status'  => false,
            'code'    => 'event_not_selected',
            'message' => 'No active event for this login. Please log out and log in again choosing an event.',
        ], 403);
    }

    // Accepts either a raw unique_number or the QR payload ("UNIQUE|...", possibly url-encoded)
    protected function devoteeFromRequest(Request $request): ?Devotee
    {
        $uniqueNumber = $request->unique_number;

        if (!$uniqueNumber && $request->qr_data) {
            $parts        = explode('|', urldecode($request->qr_data));
            $uniqueNumber = $parts[0] ?? null;
        }

        if (!$uniqueNumber) {
            return null;
        }

        return Devotee::where('unique_number', trim($uniqueNumber))->first();
    }

    protected function belongsToEvent(Devotee $devotee, Event $event): bool
    {
        return $event->accepts($devotee);
    }

    protected function wrongEventResponse(Devotee $devotee, Event $event)
    {
        return response()->json([
            'status'  => false,
            'code'    => 'wrong_event',
            'message' => 'This QR code is not valid for this event.',
        ], 422);
    }

    protected function attendancePayload(?Attendance $attendance): ?array
    {
        if (!$attendance) {
            return null;
        }

        return [
            'status'        => $attendance->status,
            'marked_by'     => $attendance->markedBy->name ?? null,
            'marked_at'     => $attendance->marked_at,
            'entry_count'   => $attendance->entry_count,
            'last_entry_at' => $attendance->last_entry_at,
            'last_entry_by' => $attendance->lastEntryBy->name ?? null,
        ];
    }

    protected function scanCount(Devotee $devotee, Event $event): int
    {
        return AttendanceScan::where('devotee_id', $devotee->id)->where('event', $event->name)->count();
    }

    protected function recentScans(Devotee $devotee, Event $event, int $limit = 5)
    {
        return AttendanceScan::where('devotee_id', $devotee->id)
            ->where('event', $event->name)
            ->with('scannedBy:id,name')
            ->latest('scanned_at')
            ->latest('id')
            ->take($limit)
            ->get()
            ->map(fn ($s) => [
                'scanned_at' => $s->scanned_at,
                'scanned_by' => $s->scannedBy->name ?? null,
            ]);
    }

    public function currentEventInfo(Request $request)
    {
        $event = $this->currentEvent($request);

        if (!$event) {
            return $this->noEventResponse();
        }

        $present = Attendance::where('event', $event->name)->where('status', 'yes')->count();

        return response()->json([
            'status' => true,
            'event'  => [
                'id'         => $event->id,
                'name'       => $event->name,
                'title'      => $event->title,
                'venue'      => $event->venue,
                'event_date' => $event->event_date ? $event->event_date->format('Y-m-d') : null,
                'registered'  => $event->eligibleDevotees()->count(),
                'open_to_all' => (bool) $event->open_to_all,
                'present'    => $present,
            ],
        ]);
    }


public function events()
{
    $events = Event::where('status', 1)
        ->with('sessions')
        ->orderBy('display_order')
        ->get()
        ->map(function ($event) {
            $registered = $event->eligibleDevotees()->count();

            return [
                'id'            => $event->id,
                'name'          => $event->name,
                'title'         => $event->title,
                'description'   => $event->description,
                'venue'         => $event->venue,
                'event_date'    => $event->event_date ? $event->event_date->format('Y-m-d') : null,
                'start_time'    => $event->start_time,
                'end_time'      => $event->end_time,
                'icon'          => $event->icon,
                'highlights'    => $event->highlights ? explode("\n", $event->highlights) : [],
                'registered'    => $registered,
                'open_to_all'   => (bool) $event->open_to_all,
                'sessions'      => $event->sessions->map(function ($s) {
                    return [
                        'session_name'  => $s->session_name,
                        'start_time'    => $s->start_time,
                        'end_time'      => $s->end_time,
                        'capacity_text' => $s->capacity_text,
                    ];
                }),
            ];
        });

    return response()->json([
        'status'          => true,
        'total_events'    => $events->count(),
        'total_registered'=> $events->sum('registered'),
        'events'          => $events,
    ]);
}

   public function scan(Request $request)
{
    $validator = Validator::make($request->all(), [
        'qr_data'       => 'required_without:unique_number|string',
        'unique_number' => 'required_without:qr_data|string',
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
    }

    $event = $this->currentEvent($request);

    if (!$event) {
        return $this->noEventResponse();
    }

    $devotee = $this->devoteeFromRequest($request);

    if (!$devotee) {
        return response()->json(['status' => false, 'message' => 'No devotee found for this QR code'], 404);
    }

    if (!$this->belongsToEvent($devotee, $event)) {
        return $this->wrongEventResponse($devotee, $event);
    }

    $userId = $request->user()->id;

    // Every valid scan is logged and counted; attendance itself is marked only once (see mark())
    [$counted, $scanCount] = DB::transaction(function () use ($devotee, $event, $userId) {
        $now = now();

        $existing = Attendance::where('devotee_id', $devotee->id)
            ->where('event', $event->name)
            ->lockForUpdate()
            ->first();

        $isRepeatRead = AttendanceScan::where('devotee_id', $devotee->id)
            ->where('event', $event->name)
            ->where('scanned_at', '>=', $now->copy()->subSeconds(self::SCAN_DEBOUNCE_SECONDS))
            ->exists();

        if (!$isRepeatRead) {
            AttendanceScan::create([
                'devotee_id' => $devotee->id,
                'event'      => $event->name,
                'scanned_by' => $userId,
                'scanned_at' => $now,
            ]);
        }

        $scanCount = $this->scanCount($devotee, $event);

        if ($existing && !$isRepeatRead) {
            $existing->update([
                'entry_count'   => $scanCount,
                'last_entry_at' => $now,
                'last_entry_by' => $userId,
            ]);
        }

        return [!$isRepeatRead, $scanCount];
    });

    $existing = Attendance::where('devotee_id', $devotee->id)
        ->where('event', $event->name)
        ->with(['markedBy:id,name', 'lastEntryBy:id,name'])
        ->first();

    // Already present: the app should show "re-entry" instead of the mark buttons
    $alreadyMarked = $existing && $existing->status === 'yes';

    return response()->json([
        'status'         => true,
        'event'          => $event->name,
        'already_marked' => $alreadyMarked,
        'counted'        => $counted,
        'scan_count'     => $scanCount,
        'message'        => $alreadyMarked
            ? 'Already marked at ' . optional($existing->marked_at)->format('d M, h:i A') . '. Re-entry allowed (scan #' . $scanCount . ').'
            : 'Valid pass. Mark attendance.',
        'devotee' => [
            'id'            => $devotee->id,
            'unique_number' => $devotee->unique_number,
            'name'          => $devotee->name,
            'mobile'        => $devotee->mobile,
            'gender'        => $devotee->gender,
            'age'           => $devotee->age,
            'photo'         => $devotee->photo ? asset($devotee->photo) : null,
            'attending_for' => $devotee->attending_for,
            'time_slot'     => $devotee->time_slot,
            'slot_location' => $devotee->slot_location,
        ],
        'attendance'   => $this->attendancePayload($existing),
        'recent_scans' => $this->recentScans($devotee, $event),
    ]);
}


// Marks attendance once; it can never be changed afterwards. Entry counting is
// done by scan(), so marking an already-present devotee does not add to the count.
public function mark(Request $request)
{
    $validator = Validator::make($request->all(), [
        'qr_data'       => 'required_without:unique_number|string',
        'unique_number' => 'required_without:qr_data|string',
        'status'        => 'nullable|in:yes,no',
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
    }

    $event = $this->currentEvent($request);

    if (!$event) {
        return $this->noEventResponse();
    }

    $devotee = $this->devoteeFromRequest($request);

    if (!$devotee) {
        return response()->json(['status' => false, 'message' => 'Devotee not found'], 404);
    }

    if (!$this->belongsToEvent($devotee, $event)) {
        return $this->wrongEventResponse($devotee, $event);
    }

    $status = $request->input('status') ?: 'yes';
    $userId = $request->user()->id;

    [$attendance, $result] = DB::transaction(function () use ($devotee, $event, $status, $userId) {
        $now       = now();
        $scanCount = $this->scanCount($devotee, $event);

        $attendance = Attendance::where('devotee_id', $devotee->id)
            ->where('event', $event->name)
            ->lockForUpdate()
            ->first();

        if (!$attendance) {
            $attendance = Attendance::create([
                'devotee_id'    => $devotee->id,
                'event'         => $event->name,
                'status'        => $status,
                'marked_by'     => $userId,
                'marked_at'     => $now,
                'entry_count'   => $scanCount,
                'last_entry_at' => $status === 'yes' ? $now : null,
                'last_entry_by' => $status === 'yes' ? $userId : null,
            ]);

            return [$attendance, 'marked'];
        }

        // Previously marked absent and now actually arriving: this is the one-time mark
        if ($attendance->status === 'no' && $status === 'yes') {
            $attendance->update([
                'status'        => 'yes',
                'marked_by'     => $userId,
                'marked_at'     => $now,
                'entry_count'   => $scanCount,
                'last_entry_at' => $now,
                'last_entry_by' => $userId,
            ]);

            return [$attendance, 'marked'];
        }

        if ($attendance->status === 'yes' && $status === 'yes') {
            return [$attendance, 're_entry'];
        }

        return [$attendance, 'locked'];
    });

    $attendance->load(['markedBy:id,name', 'lastEntryBy:id,name']);

    $data = [
        'devotee_id'    => $devotee->id,
        'unique_number' => $devotee->unique_number,
        'name'          => $devotee->name,
        'event'         => $event->name,
        'attendance'    => $this->attendancePayload($attendance),
    ];

    if ($result === 'locked') {
        return response()->json([
            'status'  => false,
            'code'    => 'already_marked',
            'message' => 'Attendance is already recorded as ' . strtoupper($attendance->status) . ' for ' . $devotee->name . ' and cannot be changed.',
            'data'    => $data,
        ], 409);
    }

    if ($result === 're_entry') {
        return response()->json([
            'status'         => true,
            'already_marked' => true,
            'message'        => 'Already marked at ' . optional($attendance->marked_at)->format('d M, h:i A') . '. Re-entry allowed for ' . $devotee->name . ' (scan #' . $attendance->entry_count . ').',
            'data'           => $data,
        ]);
    }

    return response()->json([
        'status'         => true,
        'already_marked' => false,
        'message'        => 'Attendance marked as ' . strtoupper($attendance->status) . ' for ' . $devotee->name,
        'data'           => $data,
    ]);
}

public function report(Request $request, string $event)
{
    $eventModel = Event::where('status', 1)->where('name', urldecode($event))->first();

    if (!$eventModel) {
        return response()->json(['status' => false, 'message' => 'Invalid event'], 422);
    }

    $event = $eventModel->name;

    $totalRegistered = $eventModel->eligibleDevotees()->count();
    $present   = Attendance::where('event', $event)->where('status', 'yes')->count();
    $absent    = Attendance::where('event', $event)->where('status', 'no')->count();
    $notMarked = $totalRegistered - $present - $absent;
    $scans = AttendanceScan::where('event', $event)
        ->groupBy('devotee_id')
        ->select('devotee_id', DB::raw('COUNT(*) as total'), DB::raw('MAX(scanned_at) as last_scan_at'))
        ->get()
        ->keyBy('devotee_id');

    // Optional filters for the devotee list (summary above always covers the whole event)
    $statusFilter = $request->query('status');   // yes | no | not_marked
    $search       = trim((string) $request->query('search'));

    $list = $eventModel->eligibleDevotees()
        ->when($search !== '', function ($q) use ($search) {
            $q->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('unique_number', 'LIKE', "%{$search}%")
                  ->orWhere('mobile', 'LIKE', "%{$search}%");
            });
        })
        ->when(in_array($statusFilter, ['yes', 'no'], true), function ($q) use ($event, $statusFilter) {
            $q->whereHas('attendances', function ($q) use ($event, $statusFilter) {
                $q->where('event', $event)->where('status', $statusFilter);
            });
        })
        ->when($statusFilter === 'not_marked', function ($q) use ($event) {
            $q->whereDoesntHave('attendances', function ($q) use ($event) {
                $q->where('event', $event);
            });
        })
        ->with(['attendances' => function ($q) use ($event) {
            $q->where('event', $event)->with('markedBy:id,name');
        }])
        ->get()
        ->map(function ($d) use ($scans) {
            $att  = $d->attendances->first();
            $scan = $scans->get($d->id);
            return [
                'unique_number' => $d->unique_number,
                'name'          => $d->name,
                'mobile'        => $d->mobile,
                'registered_for'=> $d->attending_for_label,
                'status'        => $att->status ?? 'not_marked',
                'marked_by'     => $att->markedBy->name ?? null,
                'marked_at'     => $att->marked_at ?? null,
                'scan_count'    => $scan ? (int) $scan->total : 0,
                'last_scan_at'  => $scan->last_scan_at ?? null,
            ];
        });

    // Every scan (entry / re-entry), newest first, paginated with ?date=&page=&per_page=.
    // scan_no is which entry it was for that devotee (1 = first entry, 2+ = re-entry).
    $perPage = min(max((int) $request->query('per_page', 50), 1), 200);

    $scanLog = AttendanceScan::where('event', $event)
        ->when($request->query('date'), function ($q, $date) {
            $q->whereDate('scanned_at', $date);
        })
        ->select('attendance_scans.*')
        ->selectRaw('(SELECT COUNT(*) FROM attendance_scans s2
                      WHERE s2.devotee_id = attendance_scans.devotee_id
                        AND s2.event = attendance_scans.event
                        AND s2.id <= attendance_scans.id) AS scan_no')
        ->with(['devotee:id,unique_number,name,mobile', 'scannedBy:id,name'])
        ->orderByDesc('id')
        ->paginate($perPage);

    return response()->json([
        'status' => true,
        'event'  => $event,
        'summary' => [
            'total_registered' => $totalRegistered,
            'present'          => $present,
            'absent'           => $absent,
            'not_marked'       => $notMarked,
            'total_scans'      => (int) $scans->sum('total'),
        ],
        'devotees' => $list,
        'scans'    => [
            'total'        => $scanLog->total(),
            'current_page' => $scanLog->currentPage(),
            'last_page'    => $scanLog->lastPage(),
            'per_page'     => $scanLog->perPage(),
            'data'         => collect($scanLog->items())->map(fn ($s) => [
                'id'            => $s->id,
                'unique_number' => $s->devotee->unique_number ?? null,
                'name'          => $s->devotee->name ?? null,
                'mobile'        => $s->devotee->mobile ?? null,
                'scan_no'       => (int) $s->scan_no,
                'scanned_at'    => $s->scanned_at,
                'scanned_by'    => $s->scannedBy->name ?? null,
            ]),
        ],
    ]);
}

// One devotee's attendance (marked once) plus every scan for the logged-in event
public function devoteeScans(Request $request, string $uniqueNumber)
{
    $event = $this->currentEvent($request);

    if (!$event) {
        return $this->noEventResponse();
    }

    $devotee = Devotee::where('unique_number', trim(urldecode($uniqueNumber)))->first();

    if (!$devotee) {
        return response()->json(['status' => false, 'message' => 'Devotee not found'], 404);
    }

    if (!$this->belongsToEvent($devotee, $event)) {
        return $this->wrongEventResponse($devotee, $event);
    }

    $attendance = Attendance::where('devotee_id', $devotee->id)
        ->where('event', $event->name)
        ->with(['markedBy:id,name', 'lastEntryBy:id,name'])
        ->first();

    $scans = AttendanceScan::where('devotee_id', $devotee->id)
        ->where('event', $event->name)
        ->with('scannedBy:id,name')
        ->orderBy('id')
        ->get()
        ->values()
        ->map(fn ($s, $i) => [
            'scan_no'    => $i + 1,
            'scanned_at' => $s->scanned_at,
            'scanned_by' => $s->scannedBy->name ?? null,
        ]);

    return response()->json([
        'status'  => true,
        'event'   => $event->name,
        'devotee' => [
            'unique_number' => $devotee->unique_number,
            'name'          => $devotee->name,
            'mobile'        => $devotee->mobile,
        ],
        'attendance' => $this->attendancePayload($attendance),
        'scan_count' => $scans->count(),
        'scans'      => $scans,
    ]);
}

public function reportAll()
{
    $data = [];

    foreach (Event::where('status', 1)->orderBy('display_order')->get() as $eventModel) {
        $event           = $eventModel->name;
        $totalRegistered = $eventModel->eligibleDevotees()->count();
        $present = Attendance::where('event', $event)->where('status', 'yes')->count();
        $absent  = Attendance::where('event', $event)->where('status', 'no')->count();
        $scans   = AttendanceScan::where('event', $event)->count();

        $data[] = [
            'event'            => $event,
            'open_to_all'      => (bool) $eventModel->open_to_all,
            'total_registered' => $totalRegistered,
            'present'          => $present,
            'absent'           => $absent,
            'not_marked'       => $totalRegistered - $present - $absent,
            'total_scans'      => $scans,
        ];
    }

    return response()->json(['status' => true, 'events' => $data]);
}
}
