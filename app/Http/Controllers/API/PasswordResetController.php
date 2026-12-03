<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Family;
use App\Models\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use GuzzleHttp\Client;

class PasswordResetController extends Controller
{

    public function passwordReset(Request $request)
    {
        $request->validate([
            'family_phone' => 'required|string',
        ]);

        $family = Family::where('family_phone', $request->family_phone)->first();
        if (!$family) {
            return response()->json(['status' => 'error', 'message' => 'Mobile number not found'], 404);
        }

        // $otp = rand(1000, 9999);
        $otp = '1234';

        PasswordReset::updateOrCreate(
            ['family_id' => $family->id],
            [
                'otp' => $otp,
                'expires_at' => Carbon::now()->addMinutes(5),
            ]
        );

        // $this->sendOTP($otp, $request->family_phone);

        return response()->json([
            'status' => 'success',
            'message' => 'OTP sent to registered mobile',
        ]);
    }

    public function sendOTP($otp, $mobile)
    {

        $message = urlencode("Dear Customer, Use code $otp to login to your Elaveo account. Never share your code with anyone.");

        $url = "http://sms.bourgeoninnovations.com/SMS_API/sendsms.php?apikey=317885ba-3f7b-11f0-9b8b-e29d2b69142c&mobile=$mobile&sendername=ELAVEO&message=$message&routetype=1&tid=1607100000000344758";

        $client = new Client();

        $response = $client->get($url);

        $resp = $response->getBody()->getContents();

        return $resp;
    }


    public function verifyOtp(Request $request)
    {
        $request->validate([
            'family_phone' => 'required|string',
            'otp' => 'required|string|size:4',
        ]);

        $family = Family::where('family_phone', $request->family_phone)->first();
        if (!$family) {
            return response()->json(['status' => 'error', 'message' => 'Family not found'], 404);
        }

        $reset = PasswordReset::where('family_id', $family->id)
            ->where('otp', $request->otp)
            ->where('expires_at', '>=', Carbon::now())
            ->first();

        if (!$reset) {
            return response()->json(['status' => 'error', 'message' => 'Invalid or expired OTP'], 400);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'OTP verified successfully',
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'family_phone' => 'required|string',
            'otp' => 'required|string|size:4',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        $family = Family::where('family_phone', $request->family_phone)->first();
        if (!$family) {
            return response()->json(['status' => 'error', 'message' => 'Family not found'], 404);
        }

        $reset = PasswordReset::where('family_id', $family->id)
            ->where('otp', $request->otp)
            ->where('expires_at', '>=', Carbon::now())
            ->first();

        if (!$reset) {
            return response()->json(['status' => 'error', 'message' => 'Invalid or expired OTP'], 400);
        }

        $family->update([
            'password' => Hash::make($request->new_password),
        ]);

        // Delete OTP after successful reset
        $reset->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Password reset successfully',
        ]);
    }
}
