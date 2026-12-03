<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomerDevice;

class DeviceController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        $familyId = $request->user()->id;

        CustomerDevice::updateOrCreate(
            ['family_id' => $familyId, 'fcm_token' => $request->fcm_token],
            ['fcm_token' => $request->fcm_token]
        );

        return response()->json(['status' => 'success']);
    }
}
