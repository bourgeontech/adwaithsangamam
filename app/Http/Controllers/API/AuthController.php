<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
   
    private const MAX_DEVICES = 15;

    // Public: active events for the event picker on the login screen
    public function loginEvents()
    {
        $events = Event::where('status', 1)
            ->orderBy('display_order')
            ->get()
            ->map(fn ($e) => [
                'id'         => $e->id,
                'name'       => $e->name,
                'title'      => $e->title,
                'event_date' => $e->event_date ? $e->event_date->format('Y-m-d') : null,
            ]);

        return response()->json(['status' => true, 'events' => $events]);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string',
            'password'    => 'required|string',
            'device_name' => 'nullable|string|max:255',
            'event_id'    => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $user = User::where('name', $request->name)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['status' => false, 'message' => 'Invalid credentials'], 401);
        }

        $event = Event::where('id', $request->event_id)->where('status', 1)->first();

        if (!$event) {
            return response()->json(['status' => false, 'message' => 'Selected event is not available'], 422);
        }

        // Keep only the newest (MAX_DEVICES - 1) tokens so the new one fits
        if (self::MAX_DEVICES !== null) {
            $keepIds = $user->tokens()
                ->latest()
                ->take(self::MAX_DEVICES - 1)
                ->pluck('id');

            $user->tokens()->whereNotIn('id', $keepIds)->delete();
        }

        $deviceName = $request->device_name
            ?? substr((string) $request->userAgent(), 0, 255)
            ?: 'unknown-device';

        // Bind this login to the chosen event; the scanner only accepts passes for it
        $newToken = $user->createToken($deviceName);
        $newToken->accessToken->forceFill(['event_id' => $event->id])->save();
        $token = $newToken->plainTextToken;

        return response()->json([
            'status'  => true,
            'message' => 'Login successful',
            'token'   => $token,
            'user'    => [
                'id'   => $user->id,
                'name' => $user->name,
            ],
            'event'   => [
                'id'         => $event->id,
                'name'       => $event->name,
                'title'      => $event->title,
                'event_date' => $event->event_date ? $event->event_date->format('Y-m-d') : null,
            ],
        ]);
    }

    // Logs out only the current device
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['status' => true, 'message' => 'Logged out']);
    }

    // Logs out all devices
    public function logoutAll(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json(['status' => true, 'message' => 'Logged out from all devices']);
    }

    // List logged-in devices
    public function devices(Request $request)
    {
        $currentId = $request->user()->currentAccessToken()->id;

        $eventNames = Event::pluck('name', 'id');

        $devices = $request->user()->tokens()
            ->latest()
            ->get(['id', 'name', 'event_id', 'last_used_at', 'created_at'])
            ->map(fn ($t) => [
                'id'           => $t->id,
                'name'         => $t->name,
                'event'        => $eventNames[$t->event_id] ?? null,
                'last_used_at' => $t->last_used_at,
                'created_at'   => $t->created_at,
                'is_current'   => $t->id === $currentId,
            ]);

        return response()->json(['status' => true, 'devices' => $devices]);
    }

    // Revoke one specific device
    public function revokeDevice(Request $request, $id)
    {
        $deleted = $request->user()->tokens()->where('id', $id)->delete();

        if (!$deleted) {
            return response()->json(['status' => false, 'message' => 'Device not found'], 404);
        }

        return response()->json(['status' => true, 'message' => 'Device revoked']);
    }
}