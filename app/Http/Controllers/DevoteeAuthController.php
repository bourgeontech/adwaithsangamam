<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\District;
use App\Models\Mandal;
use App\Models\DevoteeType;


use Illuminate\Support\Facades\Validator;
use App\Models\Devotee;
use App\Models\DevoteeAddress;
use App\Models\Temple;
use App\Models\OtpVerification;

use Illuminate\Support\Facades\Storage;

class DevoteeAuthController extends Controller
{
    public function showLogin()
    {
        return view('devotees.login');
    }

 
    
public function sendLoginOtp(Request $request)
{
    $request->validate([
        'mobile' => 'required|digits:10|exists:devotees,mobile'
    ], [
        'mobile.exists' => 'Mobile number not registered'
    ]);

    $mobile = '91' . $request->mobile; // Add country code (India)

    $otp = rand(1000, 9999);

    OtpVerification::updateOrCreate(
        ['mobile' => $request->mobile],
        [
            'otp'         => $otp,
            'expires_at'  => now()->addMinutes(5),
            'attempts'    => 0,
            'is_verified' => false
        ]
    );

   $message = "Jai Shankara, Your verification code is $otp Regards Kalady Sri Adi Shankara Madom,Telangana.
";

    $smsSent = $this->sendSms($mobile, $message);

    if (!$smsSent) {
        return back()->withErrors(['mobile' => 'Failed to send OTP. Try again.']);
    }

    session(['login_mobile' => $request->mobile]);

    return back()->with('otp_sent', true)
                 ->with('success', 'OTP sent successfully');
}public function verifyLoginOtp(Request $request)
{
    $request->validate([
        'mobile' => 'required|digits:10',
        'otp'    => 'required|digits:4'
    ]);

    $record = OtpVerification::where('mobile', $request->mobile)->first();

    if (!$record) {
        return back()->withErrors(['otp' => 'OTP not found']);
    }

    if (now()->greaterThan($record->expires_at)) {
        return back()->withErrors(['otp' => 'OTP expired']);
    }

    if ($record->attempts >= 3) {
        return back()->withErrors(['otp' => 'Too many attempts. Try again later.']);
    }

    if ($record->otp == $request->otp) {

        $devotee = Devotee::where('mobile', $request->mobile)->first();

        Auth::guard('devotee')->login($devotee);

        // Mark as verified
        $record->update([
            'is_verified' => true,
            'otp' => null
        ]);

        session()->forget('login_mobile');
        session()->forget('devotee_photo_skip_allowed');

        return redirect()->route('devotees.dashboard');
    }

    $record->increment('attempts');

    return back()->withErrors(['otp' => 'Invalid OTP']);
}
 private function sendSms($mobile, $message)
{
    $baseUrl    = config('sms.base_url');   
    $apiKey     = config('sms.api_key');
    $sender     = config('sms.sender');
    $templateId = config('sms.template_id');

    $url = $baseUrl . "?apikey={$apiKey}"
        . "&mobile={$mobile}" // âœ… REMOVE extra 91 here
        . "&sendername={$sender}"
        . "&message=" . urlencode($message)
        . "&routetype=1"
        . "&tid={$templateId}";

    $response = file_get_contents($url);

    if ($response) {
        return true;   // âœ… Return true if API responded
    }

    return false;
}



public function mandalMembers()
{
    $coordinator = Auth::guard('devotee')->user();

    // ✅ Only allow access if this devotee is actually a mandal coordinator
    if ($coordinator->is_coordinator_willing != 2) {
        abort(403, 'Unauthorized access.');
    }

    // ✅ Get the coordinator's own mandal_id from devotee_addresses
    $coordinatorAddress = \App\Models\DevoteeAddress::where('devotee_id', $coordinator->id)->first();

    if (!$coordinatorAddress || !$coordinatorAddress->mandal_id) {
        return back()->with('error', 'No mandal assigned to your profile.');
    }

    $mandalId = $coordinatorAddress->mandal_id;

    // ✅ All devotee IDs under this mandal
    $mandalDevoteeIds = \App\Models\DevoteeAddress::where('mandal_id', $mandalId)
        ->pluck('devotee_id');

    // ✅ Counts by attending_for — scoped to this mandal
    $kotiNamarchanaCount = \App\Models\Devotee::whereIn('id', $mandalDevoteeIds)
        ->where('attending_for', 'Koti Namarchana')
        ->count();

    $sevadalCount = \App\Models\Devotee::whereIn('id', $mandalDevoteeIds)
        ->where('attending_for', 'Sevadal')
        ->count();

    $soundaryaLahariCount = \App\Models\Devotee::whereIn('id', $mandalDevoteeIds)
        ->where('attending_for', 'Soundarya Lahari Parayanam')
        ->count();

    // ✅ Devotees under this mandal whose attending_for = Koti Namarchana (table listing)
    $members = \App\Models\Devotee::whereIn('id', $mandalDevoteeIds)
        ->where('attending_for', 'Koti Namarchana')
        ->get();

    return view('devotees.dashboard.mandal_members', compact(
        'members',
        'mandalId',
        'kotiNamarchanaCount',
        'sevadalCount',
        'soundaryaLahariCount'
    ));
}

public function resendLoginOtp()
{
    $mobile = session('login_mobile');

    if (!$mobile) {
        return redirect()->route('devotee.login');
    }

    $otp = rand(1000,9999);

    OtpVerification::updateOrCreate(
        ['mobile'=>$mobile],
        [
            'otp'=>$otp,
            'expires_at'=>now()->addMinutes(5),
            'attempts'=>0,
            'is_verified'=>false
        ]
    );

    $message = "Jai Shankara, Your verification code is $otp Regards Kalady Sri Adi Shankara Madom,Telangana.";

    $this->sendSms('91'.$mobile,$message);

    return back()->with('success','OTP resent successfully');
}

public function resetLogin()
{
    session()->forget('login_mobile');
    return redirect()->route('devotee.login');
}

public function logout(Request $request)
{
    Auth::guard('devotee')->logout();   // logout devotee guard

    $request->session()->invalidate();  // destroy session
    $request->session()->regenerateToken(); // prevent CSRF issues

    return redirect()->route('devotee.login')
        ->with('success', 'Logged out successfully');
}



public function coordinatorDecision(Request $request)
{
    if ($request->decision === 'yes') {
        // Mark as willing coordinator
        Auth::guard('devotee')->user()->update(['is_coordinator_willing' => 1]);
    }

    return redirect()->route('download.idcard');
}


// public function dashboard()
// {
//     $devotee = Auth::guard('devotee')->user();
//     $devotee->load('address');
//     $userId  = $devotee->id;

//     // Visitors added by this devotee
//     $totalVisitors = Devotee::where('referered_person_id', $userId)->count();

//     // Get current devotee's mandal_id
//     $mandalId = $devotee->address->mandal_id ?? null;

//     if ($mandalId) {
//         // All devotees in the same mandal
//         $swamis = Devotee::whereHas('address', function ($q) use ($mandalId) {
//                         $q->where('mandal_id', $mandalId);
//                     })->get();

//         // Total devotees in mandal
//         $totalSwamis = Devotee::whereHas('address', function ($q) use ($mandalId) {
//                             $q->where('mandal_id', $mandalId);
//                         })->count();

//         // Confirmed devotees in mandal
//         $confirmed = Devotee::whereHas('address', function ($q) use ($mandalId) {
//                             $q->where('mandal_id', $mandalId);
//                         })->where('status', 1)->count();

//         // Pending devotees in mandal
//         $pending = Devotee::whereHas('address', function ($q) use ($mandalId) {
//                         $q->where('mandal_id', $mandalId);
//                     })->where('status', 0)->count();

//     } else {
//         $swamis      = collect();
//         $totalSwamis = 0;
//         $confirmed   = 0;
//         $pending     = 0;
//     }

//     // Temples added
//     $templesAdded = Temple::where('created_by', $userId)->count();

//     $temples = Temple::all();

//     return view('devotees.dashboard', compact(
//         'devotee',
//         'swamis',
//         'totalSwamis',
//         'confirmed',
//         'pending',
//         'templesAdded',
//         'totalVisitors',
//         'temples'
//     ));
// }


public function dashboard()
{
    $devotee = Auth::guard('devotee')->user();
    $devotee->load('address');
    $userId  = $devotee->id;

    // Visitors added by this devotee
    $totalVisitors = Devotee::where('referered_person_id', $userId)->count();

    // Get current devotee's mandal_id
    $mandalId = $devotee->address->mandal_id ?? null;

    if ($mandalId) {
        // All devotees in the same mandal
        $swamis = Devotee::whereHas('address', function ($q) use ($mandalId) {
                        $q->where('mandal_id', $mandalId);
                    })->get();

        // Total Koti Namarchana devotees in mandal
        $totalSwamis = Devotee::where('attending_for', 'Koti Namarchana')
                        ->whereHas('address', function ($q) use ($mandalId) {
                            $q->where('mandal_id', $mandalId);
                        })->count();

        // Confirmed devotees in mandal
        $confirmed = Devotee::whereHas('address', function ($q) use ($mandalId) {
                            $q->where('mandal_id', $mandalId);
                        })->where('status', 1)->count();

        // Pending devotees in mandal
        $pending = Devotee::whereHas('address', function ($q) use ($mandalId) {
                        $q->where('mandal_id', $mandalId);
                    })->where('status', 0)->count();

    } else {
        $swamis      = collect();
        $totalSwamis = 0;
        $confirmed   = 0;
        $pending     = 0;
    }

    // Temples added
    $templesAdded = Temple::where('created_by', $userId)->count();

    $temples = Temple::all();

    return view('devotees.dashboard', compact(
        'devotee',
        'swamis',
        'totalSwamis',
        'confirmed',
        'pending',
        'templesAdded',
        'totalVisitors',
        'temples'
    ));
}
public function changeGuru(Request $request)
{
    $devotee = Auth::guard('devotee')->user();

    $devotee->guruswamy_id = $request->guruswamy_id;
    $devotee->save();

    return redirect()->back()->with('success','Guruswami updated');
}

// public function updateProfile(Request $request)
// {
//     $devotee = Auth::guard('devotee')->user();

//     /* ==============================
//       VALIDATION
//     ============================== */
//     $rules = [
//         'name'                => 'required|string|max:150',
//         'mobile'              => 'required|digits:10',
//         'email'               => 'nullable|email',
//         'age'                 => 'nullable|integer|min:1',
//         'gender'              => 'nullable|in:Male,Female,Other',
//         'temple_id'           => 'nullable|exists:temples,id',
//         'attending_for'       => 'nullable|in:Koti Namarchana,Soundarya Lahari Parayanam,Sevadal,Devotee',
//         'photo'               => 'nullable|image|mimes:jpeg,jpg,png|max:5048',
//         // System fields
//         'devotee_type_id'     => 'nullable|exists:devotee_types,id',
//         'slot_location'       => 'nullable|in:Ground,Gallery',
//         'coordinator_id'      => 'nullable|exists:devotees,id',
//         // Address
//         'house_name'          => 'nullable|string|max:150',
//         'street_name'         => 'nullable|string|max:150',
        
//         'district_id'         => 'nullable|exists:districts,id',
//         'mandal_id'           => 'nullable|exists:mandals,id',
//         'state'               => 'nullable|string|max:150',
//     ];

//     // Koti Namarchana extra fields
//     if ($request->attending_for === 'Koti Namarchana') {
//         $rules['no_times_sabarimala'] = 'nullable|integer|min:0';
//         $rules['time_slot']           = 'nullable|in:morning,afternoon,both';
//     }

//     $request->validate($rules);

//     /* ==============================
//       DEVOTEE DATA
//     ============================== */
//     $data = [
//         'name'          => $request->name,
//         'mobile'        => $request->mobile,
//         'email'         => $request->email,
//         'age'           => $request->age,
//         'gender'        => $request->gender,
//         'temple_id'     => $request->temple_id,
//         'attending_for' => $request->attending_for,
//         // System fields
//         'devotee_type_id' => $request->devotee_type_id,
//         'slot_location'   => $request->slot_location,
//         'coordinator_id'  => $request->coordinator_id,
//     ];

//     // Koti Namarchana specific
//     if ($request->attending_for === 'Koti Namarchana') {
//         $data['no_times_sabarimala'] = $request->no_times_sabarimala;
//         $data['time_slot']           = $request->time_slot;

//         // Auto-recalculate devotee type if no_times_sabarimala changed
//         if ($request->filled('no_times_sabarimala') && !$request->filled('devotee_type_id')) {
//             $times = $request->no_times_sabarimala;
//             $type  = DevoteeType::where('min_count', '<=', $times)
//                 ->where(function ($q) use ($times) {
//                     $q->where('max_count', '>=', $times)
//                       ->orWhereNull('max_count');
//                 })
//                 ->first();
//             $data['devotee_type_id'] = $type->id ?? null;
//         }
//     } else {
//         // Clear Koti-specific fields if attending_for changed
//         $data['no_times_sabarimala'] = null;
//         $data['time_slot']           = null;
//     }

//     /* ==============================
//       PHOTO UPLOAD
//     ============================== */
//     if ($request->hasFile('photo')) {
//         // Delete old photo
//         if ($devotee->photo && file_exists(public_path($devotee->photo))) {
//             unlink(public_path($devotee->photo));
//         }
//         $photoName     = time() . '_' . uniqid() . '.' . $request->photo->extension();
//         $request->photo->move(public_path('uploads/devotees'), $photoName);
//         $data['photo'] = 'uploads/devotees/' . $photoName;
//     }

//     /* ==============================
//       UPDATE DEVOTEE
//     ============================== */
//     DB::table('devotees')
//         ->where('id', $devotee->id)
//         ->update($data);

//     /* ==============================
//       UPDATE ADDRESS
//     ============================== */
//     DB::table('devotee_addresses')->updateOrInsert(
//         ['devotee_id' => $devotee->id],
//         [
//             'house_name'  => $request->attending_for !== 'Devotee' ? $request->house_name  : null,
//             'street_name' => $request->attending_for !== 'Devotee' ? $request->street_name : null,
          
//             'district_id' => $request->district_id,
//             'mandal_id'   => $request->mandal_id,
//             'state'       => $request->state,
//             'updated_at'  => now(),
//         ]
//     );

//     return redirect()->route('my.profile')
//         ->with('success', 'Profile Updated Successfully');
// }


public function updateProfile(Request $request)
{
    $devotee = Auth::guard('devotee')->user();

    /* ==============================
       VALIDATION
    ============================== */
    $request->validate([
        'name'            => 'required|string|max:150',
        'mobile'          => 'required|digits:10',
        'email'           => 'nullable|email',
        'age'             => 'nullable|integer|min:12',
        'gender'          => 'nullable|in:Male,Female,Other',
        'temple_id'       => 'nullable|exists:temples,id',
        // 'attending_for'   => 'nullable|in:Koti Namarchana,Soundarya Lahari Parayanam,Sevadal,Devotee',
        'photo'           => 'nullable|image|mimes:jpeg,jpg,png|max:5048',
        // 'devotee_type_id' => 'nullable|exists:devotee_type,id',
        // 'slot_location'   => 'nullable|in:Ground,Gallery',
        // 'coordinator_id'  => 'nullable|exists:devotees,id',
        'is_coordinator_willing' => 'nullable|in:0,2',
        // 'no_times_sabarimala' => 'nullable|integer|min:0',
        // 'time_slot'       => 'nullable|in:morning,afternoon,both',
        'house_name'      => 'nullable|string|max:150',
        'street_name'     => 'nullable|string|max:150',
        // 'district_id'     => 'nullable|exists:districts,id',
        // 'mandal_id'       => 'nullable|exists:mandals,id',
        // 'state'           => 'nullable|string|max:150',
    ]);

    /* ==============================
       DEVOTEE DATA
    ============================== */
    $data = [
        'name'                => $request->name,
        'mobile'              => $request->mobile,
        'email'               => $request->email,
        'age'                 => $request->age,
        'gender'              => $request->gender,
        'temple_id'           => $request->temple_id,
         'is_coordinator_willing'=>$request-> is_coordinator_willing,
        // 'attending_for'       => $request->attending_for,
        // 'devotee_type_id'     => $request->devotee_type_id,
        // 'slot_location'       => $request->slot_location,
        // 'coordinator_id'      => $request->coordinator_id,
        // 'no_times_sabarimala' => $request->no_times_sabarimala,
        // 'time_slot'           => $request->time_slot,
    ];

    /* ==============================
       PHOTO UPLOAD
    ============================== */
    if ($request->hasFile('photo')) {
        if ($devotee->photo && file_exists(public_path($devotee->photo))) {
            unlink(public_path($devotee->photo));
        }
        $photoName     = time() . '_' . uniqid() . '.' . $request->photo->extension();
        $request->photo->move(public_path('uploads/devotees'), $photoName);
        $data['photo'] = 'uploads/devotees/' . $photoName;
    }

    /* ==============================
       UPDATE DEVOTEE
    ============================== */
    DB::table('devotees')
        ->where('id', $devotee->id)
        ->update($data);

    /* ==============================
       UPDATE ADDRESS
    ============================== */
    DB::table('devotee_addresses')->updateOrInsert(
        ['devotee_id' => $devotee->id],
        [
            'house_name'  => $request->house_name,
            'street_name' => $request->street_name,
            // 'district_id' => $request->district_id,
            // 'mandal_id'   => $request->mandal_id,
            // 'state'       => $request->state,
            'updated_at'  => now(),
        ]
    );

    return redirect()->route('my.profile')
        ->with('success', 'Profile Updated Successfully');
}

public function storeGuruAjax(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name'               => 'required|string|max:150',
        'age'                => 'required|integer|min:1',
        'gender'             => 'required|in:Male,Female',
        'mobile'             => 'required|digits:10|unique:devotees,mobile',
        'email'              => 'nullable|email',
        'time_slot'          => 'required',
        'photo'              => 'required|image|mimes:jpeg,jpg,png|min:5|max:5048',
        'pincode'            => 'required',
        'state'              => 'required',
        'district'           => 'required',
        'area'               => 'required',
        'temple_id'          => 'nullable',
        'no_times_sabarimala'=> 'required|integer|min:1',
        'guruswamy_id'       => 'nullable|exists:devotees,id'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()->toArray(),
            'bag'    => 'guru'
        ], 422);
    }

    /* =========================
       GURUSWAMI PINCODE CHECK
       (type_id 3 = Guruswami: times >= 18)
    ========================= */
    $times   = (int) $request->no_times_sabarimala;
    $pincode = $request->pincode;

    // Determine devotee type same logic as below
    if ($times == 1) {
        $devoteeTypeId = 1;
    } elseif ($times >= 2 && $times <= 17) {
        $devoteeTypeId = 2;
    } elseif ($times >= 18) {
        $devoteeTypeId = 3;
    } else {
        $devoteeTypeId = null;
    }

    // Only block if this is a Guruswami (type 3)
    if ($devoteeTypeId == 3) {
        $mandalExists = DevoteeAddress::where('pincode', $pincode)
            ->whereHas('devotee', function ($q) {
                $q->where('devotee_type_id', 3);
            })
            ->exists();

        if ($mandalExists) {
            return response()->json([
                'status'  => false,
                'mandal_error' => 'గురుస్వాముల కోసం పరిమిత సంఖ్యలో మాత్రమే స్లాట్లు అందుబాటులో ఉన్నందున, ప్రతి మండలం నుండి ఒక గురుస్వామికి మాత్రమే నమోదు అవకాశం కల్పించబడుతుంది. | Sorry, someone already registered from your Mandal. For assistance contact 8350903080.'
            ], 422);
        }
    }

    /* =========================
       PHOTO UPLOAD
    ========================= */
    $photoPath = null;
    if ($request->hasFile('photo')) {
        $photoName = time() . '_' . uniqid() . '.' . $request->photo->extension();
        $request->photo->move(public_path('uploads/devotees'), $photoName);
        $photoPath = 'uploads/devotees/' . $photoName;
    }

    /* =========================
       UNIQUE NUMBER GENERATION
    ========================= */
    $last         = Devotee::latest('id')->first();
    $number       = $last ? $last->id + 99 : 99;
    $uniqueNumber = 'KSMT' . str_pad($number, 5, '0', STR_PAD_LEFT) . 'AS';

    /* =========================
       SAVE DEVOTEE
    ========================= */
    $devotee = DB::transaction(function () use ($request, $photoPath, $uniqueNumber, $devoteeTypeId) {

        $devotee = Devotee::create([
            'name'                => $request->name,
            'age'                 => $request->age,
            'gender'              => $request->gender,
            'mobile'              => $request->mobile,
            'email'               => $request->email,
            'photo'               => $photoPath,
            'time_slot'           => $request->time_slot,
            'temple_id'           => $request->temple_id,
            'attending_for'       => 'Koti Namarchana',
            'devotee_type_id'     => $devoteeTypeId,
            'no_times_sabarimala' => $request->no_times_sabarimala,
            'guruswamy_id'        => $request->guruswamy_id,
            'unique_number'       => $uniqueNumber,
            'status'              => 1
        ]);

        DevoteeAddress::create([
            'devotee_id'  => $devotee->id,
            'pincode'     => $request->pincode,
            'state'       => $request->state,
            'district'    => $request->district,
            'area'        => $request->area,
            'house_name'  => $request->house_name,
            'street_name' => $request->street_name
        ]);

        return $devotee;
    });

    return response()->json([
        'status'        => true,
        'id'            => $devotee->id,
        'name'          => $devotee->name,
        'unique_number' => $devotee->unique_number
    ]);
}

public function storeAjax(Request $request)
{
    try {

        $validator = Validator::make(
            $request->all(),
            [
                'name_soundarya' => 'required',
                'age_soundarya' => 'required',
                'gender_soundarya' => 'required',
                'mobile' => 'required|digits:10|unique:devotees,mobile',
                 'photo' => 'required|image|mimes:jpeg,jpg,png|min:5|max:5048',
            ],
            [
                'mobile.required' => 'Mobile number is required',
                'mobile.digits'   => 'Mobile number must be 10 digits',
                'mobile.unique'   => 'Mobile number already registered',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        /* =========================
           PHOTO UPLOAD (PUBLIC FOLDER)
        ========================= */

        $photoPath = null;

        if ($request->hasFile('photo')) {

            $photoName = time().'_'.uniqid().'.'.$request->photo->extension();

            // Make sure folder exists
            $destinationPath = public_path('uploads/devotees');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $request->photo->move($destinationPath, $photoName);

            $photoPath = 'uploads/devotees/'.$photoName;
        }

        /* =========================
           UNIQUE NUMBER GENERATION
        ========================= */

        $last = Devotee::latest('id')->first();

        $number = $last ? $last->id + 99 : 99;

        $uniqueNumber = 'KSMT' . str_pad($number, 5, '0', STR_PAD_LEFT) . 'AS';

        /* =========================
           SAVE DATA (TRANSACTION)
        ========================= */

        $devotee = DB::transaction(function () use ($request, $photoPath, $uniqueNumber) {

            $devotee = Devotee::create([
                'name' => $request->name_soundarya,
                'age' => $request->age_soundarya,
                'gender' => $request->gender_soundarya,
                'mobile' => $request->mobile,
                'attending_for' => 'Devotee',
                'referered_person_id' => auth()->guard('devotee')->id(),
                'photo' => $photoPath,
                'unique_number' => $uniqueNumber,
            ]);

            DevoteeAddress::create([
                'devotee_id' => $devotee->id,
                'pincode' => $request->pincode,
                'state' => $request->state,
                'district' => $request->district,
                'area' => $request->area
            ]);

            return $devotee;
        });

        return response()->json([
            'status' => true,
            'message' => 'Devotee Added Successfully',
            'unique_number' => $devotee->unique_number,
            'redirect' => route('devotees.dashboard')
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'error' => $e->getMessage()
        ]);
    }
}


public function myProfile()
{
    $devotee = Auth::guard('devotee')->user()->load([
        'address',
        'address.district',
        'address.mandal',
        'temple',
        'devoteeType',
        'coordinator',
        
    ]);

    $temples      = Temple::all();
    $districts    = District::all();
    $devoteeTypes = DevoteeType::all();

    $mandals      = collect();
    $coordinators = collect();

    // Pre-load mandals for current district
    if ($devotee->address && $devotee->address->district_id) {
        $mandals = Mandal::where('district_id', $devotee->address->district_id)->get();
    }

    // Pre-load coordinators for current mandal
    if ($devotee->address && $devotee->address->mandal_id) {
        $coordinators = Devotee::where('is_coordinator_willing', 2)
            ->whereHas('address', function ($q) use ($devotee) {
                $q->where('mandal_id', $devotee->address->mandal_id);
            })
            ->get(['id', 'name', 'mobile']);
    }

    return view('devotees.dashboard.myprofile', compact(
        'devotee',
        'temples',
        'districts',
        'devoteeTypes',
        'mandals',
        'coordinators'
    ));
}



public function idcard()
{
    $devotee = Auth::guard('devotee')->user()->load([
        'address.district',
        'address.mandal',
        'devoteeType',
        'coordinator'
    ]);

    // A devotee with no photo is sent to the upload-photo step every time
    // they land here, regardless of type — UNLESS they just clicked "Skip
    // for now" on that very step (flagged in session for this visit only),
    // in which case let them straight through to the card without looping
    // back. A fresh login later clears the flag and asks again.
    if (empty($devotee->photo) && !session('devotee_photo_skip_allowed')) {
        return redirect()->route('devotees.uploadPhoto');
    }

    $temples = Temple::all();
    return view('devotees.dashboard.Idcard', compact('devotee', 'temples'));
}



public function swamidetails()
{
    $devotee = Auth::guard('devotee')->user();
    $temples = Temple::all(); 

    // âœ… Use relationship instead of find()
   if ($devotee->guruswamy_id) {

    $guruId = $devotee->guruswamy_id;

} else {

    $guruId = $devotee->id;
}

// ðŸ”¥ Always fetch guru from SAME guruId used for swamis
$guru = Devotee::find($guruId);
    // All devotees under this guru
    $swamis = Devotee::where('guruswamy_id', $guruId)->get();

    $totalSwamis = $swamis->count();

    $guruswamis = Devotee::whereHas('devoteeType', function ($q) {
        $q->where('name', 'Guruswami');
    })
    ->with('devoteeType')
    ->withCount('kanniSwamis')
    ->get()
    ->filter(function ($d) {
        return $d->devoteeType->max_count == null 
            || $d->kanni_swamis_count < $d->devoteeType->max_count;
    });

    return view('devotees.dashboard.swamidetails', compact(
        'devotee',
        'temples',
        'guruswamis',
        'totalSwamis',
        'swamis',
        'guru'
    ));
}
public function generatepass()
{
      $devotee = Auth::guard('devotee')->user();
    $temples = Temple::all();
    return view('devotees.dashboard.generatevisitor', compact(
        'devotee','temples'
 ));
}


public function communication()
{
    
    return view('devotees.dashboard.communication');
}



}
