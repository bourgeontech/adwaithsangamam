<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EventController extends Controller
{

    public function upcomingEvents(Request $request)
    {
        $now = Carbon::now();
        $user = $request->user();

        $events = Event::where('datetime', '>=', $now)
            ->orderBy('datetime', 'asc')
            ->with(['rsvps' => function ($q) use ($user) {
                $q->where('family_id', $user->id);
            }])
            ->get(['id', 'name', 'datetime', 'banner', 'description']);

        $events = $events->map(function ($event) {
            $event->user_response = $event->rsvps->first()->response ?? null;
            unset($event->rsvps);
            return $event;
        });

        return response()->json([
            'status' => 'success',
            'events' => $events,
        ]);
    }


    public function rsvp(Request $request, $eventId)
    {
        $request->validate([
            'response' => 'required|in:yes,no,maybe',
        ]);

        $customer = $request->user();

        $rsvp = \DB::table('event_rsvps')->updateOrInsert(
            ['event_id' => $eventId, 'family_id' => $customer->id],
            ['response' => $request->response, 'updated_at' => now()]
        );

        return response()->json([
            'status' => 'success',
            'message' => 'RSVP saved successfully'
        ]);
    }

}
