<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceScan;
use App\Models\Devotee;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

// Admin view of gate attendance: marked once per devotee per event, plus every scan (entries/re-entries)
class AttendanceReportController extends Controller
{
    // Older databases have no display_order on events, so only sort by it when present
    protected function events()
    {
        return Event::when(Schema::hasColumn('events', 'display_order'), function ($q) {
                $q->orderBy('display_order');
            })
            ->orderBy('id')
            ->get();
    }

    protected function selectedEvent(Request $request, $events): ?Event
    {
        $eventId = $request->query('event_id');

        return $eventId ? $events->firstWhere('id', (int) $eventId) : $events->first();
    }

    protected function summary(Event $event): array
    {
        $eventName  = $event->name;
        $registered = $event->eligibleDevotees()->count();
        $present    = Attendance::where('event', $eventName)->where('status', 'yes')->count();
        $absent     = Attendance::where('event', $eventName)->where('status', 'no')->count();

        $scans   = AttendanceScan::where('event', $eventName)->count();
        $scanned = AttendanceScan::where('event', $eventName)->distinct()->count('devotee_id');

        return [
            'registered' => $registered,
            'present'    => $present,
            'absent'     => $absent,
            'not_marked' => $registered - $present - $absent,
            'scans'      => $scans,
            're_entries' => $scans - $scanned,
        ];
    }

    // Devotees of the event with attendance status, scan count and last scan, filtered
    protected function devoteeQuery(Request $request, Event $event)
    {
        $eventName = $event->name;
        $status    = $request->query('status');
        $search    = trim((string) $request->query('keyword'));

        return $event->eligibleDevotees()
            ->select('devotees.id', 'devotees.unique_number', 'devotees.name', 'devotees.mobile', 'devotees.attending_for')
            ->addSelect([
                'scan_count' => AttendanceScan::selectRaw('COUNT(*)')
                    ->whereColumn('devotee_id', 'devotees.id')
                    ->where('event', $eventName),
                'last_scan_at' => AttendanceScan::selectRaw('MAX(scanned_at)')
                    ->whereColumn('devotee_id', 'devotees.id')
                    ->where('event', $eventName),
            ])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('unique_number', 'LIKE', "%{$search}%")
                      ->orWhere('mobile', 'LIKE', "%{$search}%");
                });
            })
            ->when(in_array($status, ['yes', 'no'], true), function ($q) use ($eventName, $status) {
                $q->whereHas('attendances', function ($q) use ($eventName, $status) {
                    $q->where('event', $eventName)->where('status', $status);
                });
            })
            ->when($status === 'not_marked', function ($q) use ($eventName) {
                $q->whereDoesntHave('attendances', function ($q) use ($eventName) {
                    $q->where('event', $eventName);
                });
            })
            ->with(['attendances' => function ($q) use ($eventName) {
                $q->where('event', $eventName)->with('markedBy:id,name');
            }])
            ->orderBy('devotees.name');
    }

    public function index(Request $request)
    {
        $events = $this->events();
        $event  = $this->selectedEvent($request, $events);
        $tab    = $request->query('tab') === 'scans' ? 'scans' : 'devotees';

        if (!$event) {
            return view('admin.attendance.index', compact('events', 'event', 'tab'));
        }

        $summary = $this->summary($event);

        if ($tab === 'scans') {
            $scans = AttendanceScan::where('event', $event->name)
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
                ->paginate(50)
                ->withQueryString();

            return view('admin.attendance.index', compact('events', 'event', 'tab', 'summary', 'scans'));
        }

        $devotees = $this->devoteeQuery($request, $event)->paginate(50)->withQueryString();

        return view('admin.attendance.index', compact('events', 'event', 'tab', 'summary', 'devotees'));
    }

    public function devotee(Request $request, Devotee $devotee)
    {
        $events = $this->events();
        $event  = $this->selectedEvent($request, $events);
        abort_unless($event, 404);

        $attendance = Attendance::where('devotee_id', $devotee->id)
            ->where('event', $event->name)
            ->with(['markedBy:id,name', 'lastEntryBy:id,name'])
            ->first();

        $scans = AttendanceScan::where('devotee_id', $devotee->id)
            ->where('event', $event->name)
            ->with('scannedBy:id,name')
            ->orderBy('id')
            ->get();

        return view('admin.attendance.devotee', compact('devotee', 'event', 'attendance', 'scans'));
    }

    // CSV download of the devotee list (same filters as the page)
    public function export(Request $request)
    {
        $events = $this->events();
        $event  = $this->selectedEvent($request, $events);
        abort_unless($event, 404);

        $query    = $this->devoteeQuery($request, $event);
        $filename = 'attendance-' . \Illuminate\Support\Str::slug($event->name) . '-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Malayalam names correctly
            fputcsv($out, ['Unique No', 'Name', 'Mobile', 'Registered For', 'Attendance', 'Marked By', 'Marked At', 'Scan Count', 'Last Scan At']);

            $query->chunk(500, function ($devotees) use ($out) {
                foreach ($devotees as $d) {
                    $att = $d->attendances->first();
                    fputcsv($out, [
                        $d->unique_number,
                        $d->name,
                        $d->mobile,
                        $d->attending_for_label,
                        $att ? strtoupper($att->status) : 'NOT MARKED',
                        $att->markedBy->name ?? '',
                        $att && $att->marked_at ? $att->marked_at->format('d-m-Y h:i A') : '',
                        (int) $d->scan_count,
                        $d->last_scan_at ? \Carbon\Carbon::parse($d->last_scan_at)->format('d-m-Y h:i A') : '',
                    ]);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
