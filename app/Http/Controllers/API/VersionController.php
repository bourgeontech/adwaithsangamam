<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;

class VersionController extends Controller
{

    public function version()
    {
        $setting = Setting::first();

        if (!$setting) {
            return response()->json([
                'success' => false,
                'message' => 'Version not set.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'android_version' => $setting->android_version_id,
            'ios_version' => $setting->ios_version_id,
        ]);
    }

}
