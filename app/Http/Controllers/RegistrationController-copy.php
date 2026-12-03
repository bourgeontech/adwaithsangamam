<?php

namespace App\Http\Controllers;

 use App\Models\Devotee;
  use App\Models\DevoteeAddress;
use App\Models\DevoteeType;
use Illuminate\Http\Request;
use App\Models\Temple;
use App\Models\Group;
use App\Models\Batch;
use App\Models\OtpVerification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Session;

class RegistrationController extends Controller
{
    /**
     * Show registration form
     */
     
  public function create()
{
    return view('devotees.registercopy');
}
   


public function showRegistration()
{
    // Guru Swami who have NOT exceeded max_count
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

    // Pedda Guruswami
    $peddaGuruswamis = Devotee::whereHas('devoteeType', function ($q) {
            $q->where('name', 'Pedda Guruswami');
        })
        ->with('devoteeType')
        ->withCount('guruSwamis')
        ->get()
        ->filter(function ($d) {
            return $d->devoteeType->max_count == null 
                || $d->guru_swamis_count < $d->devoteeType->max_count;
        });

    $temples = Temple::where('status', 1)->get();

    // ðŸ”¹ Devotee counts
    $kanniCount = Devotee::where('devotee_type_id', 1)->count();
    $swamiCount = Devotee::where('devotee_type_id', 2)->count();
    $guruCount  = Devotee::where('devotee_type_id', 3)->count();

    return view('devotees.register', compact(
        'guruswamis',
        'peddaGuruswamis',
        'temples',
        'kanniCount',
        'swamiCount',
        'guruCount'
    ));
}




public function store(Request $request)
{


$mobile = session('mobile_verified');

if (!$mobile) {
    return redirect()->route('devotees.register')
        ->withErrors(['mobile' => 'Mobile verification required.']);
}

if (Devotee::where('mobile', $mobile)->exists()) {
    return redirect()->route('devotees.register')
        ->withErrors(['mobile' => 'This mobile number is already registered.']);
}
  /* ==============================
       VALIDATION (ALL TOGETHER)
    ============================== */

    $rules = [
        // 'attending_for' => 'required|in:koti Namarchana,soundarya',
        'attending_for' => 'required|in:Koti Namarchana,Soundarya Lahari Parayanam,Sevadal,Devotee',
        'pincode'       => 'required',
        'state'         => 'required',
        'district'      => 'required',
        'area'          => 'required',
        'photo' => 'required|image|mimes:jpeg,jpg,png|min:5|max:5048',
        // 'id_proof'      => 'required|file|max:2048',
    ];

    if ($request->attending_for === 'Koti Namarchana') {

        $rules = array_merge($rules, [
            'name'                => 'required|string|max:150',
            'age'                 => 'required|integer|min:1',
            'gender'              => 'required|in:Male,Female',
            'no_times_sabarimala' => 'required|integer|min:0',
            'time_slot' => 'required|in:09:00-12:00 pm,02:00-05:00 pm,both',
        ]);

    } else {

        $rules = array_merge($rules, [
            'name_soundarya'   => 'required|string|max:150',
            'age_soundarya'    => 'required|integer|min:1',
            'gender_soundarya' => 'required|in:Male,Female',
        ]);
    }

    // $validated = $request->validate($rules);
$validator = Validator::make($request->all(), $rules);

if ($validator->fails()) {
    return back()
        ->withErrors($validator)
        ->withInput()
       ->with('photo_name', $request->hasFile('photo') 
    ? $request->file('photo')->getClientOriginalName() 
    : null);
}
    /* ==============================
       SLOT LIMIT
    ============================== */
$limits = [
    'Koti Namarchana' => 12000,
    'Soundarya Lahari Parayanam'=> 12000,
    'Sevadal' => 12000,
    'Devotee' => 12000,
];
    $currentCount = Devotee::where('attending_for', $request->attending_for)->count();

    if ($currentCount >= $limits[$request->attending_for]) {
        return back()
            ->withErrors(['attending_for' => 'Sorry! Slots are full.'])
            ->withInput();
    }



/* ==============================
   GURUSWAMI PINCODE CHECK
============================== */
if ($request->attending_for === 'Koti Namarchana') {

    $times  = (int) $request->no_times_sabarimala;
    $pincode = $request->pincode;

    $type = DevoteeType::where('min_count', '<=', $times)
        ->where(function ($q) use ($times) {
            $q->where('max_count', '>=', $times)
              ->orWhereNull('max_count');
        })
        ->first();

    $typeId = $type->id ?? null;

    // Only check for Guruswami (type_id = 3)
    if ($typeId == 3) {

        $exists = DevoteeAddress::where('pincode', $pincode)
            ->whereHas('devotee', function ($q) {
                $q->where('devotee_type_id', 3);
            })
            ->exists();
if ($exists) {
    return back()
        ->with('mandal_error', 'గురుస్వాముల కోసం పరిమిత సంఖ్యలో మాత్రమే స్లాట్లు అందుబాటులో ఉన్నందున, ప్రతి మండలం నుండి ఒక గురుస్వామికి మాత్రమే నమోదు అవకాశం కల్పించబడుతుంది. | Sorry, someone already registered from your Mandal. For assistance contact 8350903080.')
        ->withInput();
}
    }
}


    /* ==============================
       FILE UPLOAD
    ============================== */

// Photo upload
$photoPath = null;
if ($request->hasFile('photo')) {
    $photoName = time() . '_' . uniqid() . '.' . $request->photo->extension();
    $request->photo->move(public_path('uploads/devotees'), $photoName);
    $photoPath = 'uploads/devotees/' . $photoName; // store relative path
}



    
    $attendingFor = $request->attending_for;

if ($attendingFor == 'soundarya') {
    $attendingFor = 'Soundarya Lahari Parayanam';
}

$last = Devotee::latest('id')->first();

$number = $last ? $last->id + 99 : 99;

$uniqueNumber = 'KSMT' . str_pad($number, 5, '0', STR_PAD_LEFT) . 'AS';


$data = [
    'attending_for' => $attendingFor,
    'mobile' => $mobile,
    'email' => $request->email,
    'photo' => $photoPath,
    'temple_id' => $request->temple_id,
    'unique_number' => $uniqueNumber,
    'status' => 1,
];

    if ($request->attending_for === 'Koti Namarchana') {
        $data['name']                = $request->name;
        $data['age']                 = $request->age;
        $data['gender']              = $request->gender;
        $data['no_times_sabarimala'] = $request->no_times_sabarimala;
        //  $data['devotee_type_id'] = $request->devotee_type_id;
        $times = $request->no_times_sabarimala;

$type = DevoteeType::where('min_count','<=',$times)
    ->where(function ($q) use ($times) {
        $q->where('max_count','>=',$times)
          ->orWhereNull('max_count');
    })
    ->first();

$data['devotee_type_id'] = $type->id ?? null;

$guruId = $request->guruswamy_id;
$typeId = $data['devotee_type_id'];

$guruId = $request->guruswamy_id;
$typeId = $data['devotee_type_id'] ?? null;

// ✅ Apply ONLY for Koti Namarchana
if ($guruId) {

    // Count devotees under this guru
    $kanniCount = Devotee::where('guruswamy_id', $guruId)
        ->where('devotee_type_id', 1)
        ->count();

    $swamiCount = Devotee::where('guruswamy_id', $guruId)
        ->where('devotee_type_id', 2)
        ->count();

    $totalCount = Devotee::where('guruswamy_id', $guruId)->count();

    // ✅ Kanni Swami limit
    if ($typeId == 1 && $kanniCount >= 18) {
        return back()->withErrors([
            'guruswamy_id' => 'Kanni Swami slots full under this Guruswami.'
        ])->withInput();
    }

    // ✅ Swami limit
    if ($typeId == 2 && $swamiCount >= 31) {
        return back()->withErrors([
            'guruswamy_id' => 'Swami slots full under this Guruswami.'
        ])->withInput();
    }

    // ✅ Total limit
    if ($totalCount >= 49) {
        return back()->withErrors([
            'guruswamy_id' => 'This Guruswami group is full (49 members reached).'
        ])->withInput();
    }
}
        $data['time_slot']           = $request->time_slot;
        $data['guruswamy_id']       = $request->guruswamy_id;
        $data['pedda_guruswamy_id'] = $request->pedda_guruswami_id;
    } else {
        $data['name']   = $request->name_soundarya;
        $data['age']    = $request->age_soundarya;
        $data['gender'] = $request->gender_soundarya;
    }
    $devotee = DB::transaction(function () use ($data, $request) {

        $devotee = Devotee::create($data);

        DevoteeAddress::create([
            'devotee_id' => $devotee->id,
            'pincode'    => $request->pincode,
            'state'      => $request->state,
            'district'   => $request->district,
            'area'       => $request->area,
            'house_name' => $request->house_name,
            'street_name'=> $request->street_name,
        ]);

        return $devotee; 
    });

// ✅ QR Code Generation
$qrContent   = urlencode($devotee->unique_number . '|' . $devotee->name . '|' . $devotee->mobile . '|' . $devotee->attending_for);
$qrFileName  = 'qr_' . $devotee->unique_number . '.png';
$qrDirectory = public_path('uploads/qrcodes');
$qrFullPath  = $qrDirectory . '/' . $qrFileName;

if (!file_exists($qrDirectory)) {
    mkdir($qrDirectory, 0755, true);
}

$qrImageData = file_get_contents(
    'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . $qrContent
);

if ($qrImageData !== false) {
    file_put_contents($qrFullPath, $qrImageData);
    $devotee->update(['qr_code' => 'uploads/qrcodes/' . $qrFileName]);
}
Auth::guard('devotee')->login($devotee);

session()->forget('mobile_verified');

return redirect()->route('devotees.dashboard');
}



public function storeTemple(Request $request)
{
    $mobile = session('mobile_verified');

    if (!$mobile) {
        return redirect()->route('devotees.register')
            ->withErrors(['mobile' => 'Mobile verification required.']);
    }

    $request->validate([
        'temple_name'    => 'required|string|max:255',
        'temple_photo' => 'required|image|mimes:jpeg,jpg,png|min:5|max:5048',
        'temple_pincode' => 'required',
    ]);

    $photoPath = null;

    if ($request->hasFile('temple_photo')) {

        $photoName = time().'_'.uniqid().'.'.$request->temple_photo->extension();

        $request->temple_photo->move(public_path('uploads/temples'), $photoName);

        $photoPath = 'uploads/temples/'.$photoName;
    }

    $temple = Temple::create([
        'name'     => $request->temple_name,
        'photo'    => $photoPath,
        'mobile'   => $mobile,
        'pincode'  => $request->temple_pincode,
        'state'    => $request->temple_state,
        'district' => $request->temple_district,
        'area'     => $request->temple_area,
        'address'  => $request->temple_address,
    ]);

    session()->forget('mobile_verified');

    return redirect()->route('temple.success', $temple->id)
        ->with('success','Temple added successfully');
}




public function checkGuruswamiSlot(Request $request)
{
    $guruId = $request->guru_id;
    $times  = (int) $request->times;

    // Get devotee type
    $type = DevoteeType::where('min_count', '<=', $times)
        ->where(function ($q) use ($times) {
            $q->where('max_count', '>=', $times)
              ->orWhereNull('max_count');
        })
        ->first();

    $typeId = $type->id ?? null;

    // ✅ Only ignore if guru not selected
    if (!$guruId) {
        return response()->json(['status' => 'ok']);
    }

    // ❗ If type not found → return error (IMPORTANT)
    if (!$typeId) {
        return response()->json([
            'status' => 'error',
            'message' => 'Invalid number of times selected'
        ]);
    }

    // Counts
    $kanniCount = Devotee::where('guruswamy_id', $guruId)
        ->where('devotee_type_id', 1)
        ->count();

    $swamiCount = Devotee::where('guruswamy_id', $guruId)
        ->where('devotee_type_id', 2)
        ->count();

    $totalCount = Devotee::where('guruswamy_id', $guruId)->count();

    // ✅ Validations
    if ($typeId == 1 && $kanniCount >= 18) {
        return response()->json([
            'status' => 'error',
            'message' => 'Kanni Swami slots full under this Guruswami.'
        ]);
    }

    if ($typeId == 2 && $swamiCount >= 31) {
        return response()->json([
            'status' => 'error',
            'message' => 'Swami slots full under this Guruswami.'
        ]);
    }

    if ($totalCount >= 49) {
        return response()->json([
            'status' => 'error',
            'message' => 'This Guruswami group is full (49 members reached).'
        ]);
    }

    return response()->json(['status' => 'ok']);
}




public function checkTimeSlot(Request $request)
{
    $timeSlot = $request->time_slot;
    $times    = (int) $request->times;

    // Get devotee type
    $type = DevoteeType::where('min_count', '<=', $times)
        ->where(function ($q) use ($times) {
            $q->where('max_count', '>=', $times)
              ->orWhereNull('max_count');
        })
        ->first();

    $typeId = $type->id ?? null;

    if (!$typeId) {
        return response()->json(['status' => 'ok']);
    }

    // ✅ Limits per devotee_type_id
    $limits = [
        1 => ['09:00-12:00 pm' => 3240, '02:00-05:00 pm' => 3240],
        2 => ['09:00-12:00 pm' => 5576, '02:00-05:00 pm' => 5576],
        3 => ['09:00-12:00 pm' => 180,  '02:00-05:00 pm' => 180],
    ];

    if (!isset($limits[$typeId])) {
        return response()->json(['status' => 'ok']);
    }

    // Count current slots
    $morningCount   = Devotee::where('devotee_type_id', $typeId)
                        ->where('time_slot', '09:00-12:00 pm')
                        ->count();

    $afternoonCount = Devotee::where('devotee_type_id', $typeId)
                        ->where('time_slot', '02:00-05:00 pm')
                        ->count();

    $morningFull   = $morningCount   >= $limits[$typeId]['09:00-12:00 pm'];
    $afternoonFull = $afternoonCount >= $limits[$typeId]['02:00-05:00 pm'];

    // ✅ Check selected slot
    if ($timeSlot === '09:00-12:00 pm' && $morningFull) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Morning slot is full! Please select Afternoon (02:00 pm - 05:00 pm).',
        ]);
    }

    if ($timeSlot === '02:00-05:00 pm' && $afternoonFull) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Afternoon slot is full! Please select Morning (09:00 am - 12:00 pm).',
        ]);
    }

    if ($timeSlot === 'both' && $morningFull && $afternoonFull) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Both slots are full! No availability remaining.',
        ]);
    }

    if ($timeSlot === 'both' && $morningFull) {
        return response()->json([
            'status'  => 'warning',
            'message' => 'Morning slot is full. Only Afternoon slot is available.',
        ]);
    }

    if ($timeSlot === 'both' && $afternoonFull) {
        return response()->json([
            'status'  => 'warning',
            'message' => 'Afternoon slot is full. Only Morning slot is available.',
        ]);
    }

    return response()->json([
        'status'          => 'ok',
        'morning_count'   => $morningCount,
        'afternoon_count' => $afternoonCount,
    ]);
}

public function showTempleSuccess($id)
{
    $temple = Temple::findOrFail($id);

    return view('devotees.temple-success', compact('temple'));
}


public function sendOtp(Request $request)
{
    $request->validate([
        'mobile' => 'required|digits:10'
    ]);

    $mobile = $request->mobile;
    
    //  $alreadyExists = Devotee::where('mobile', $mobile)->exists();
$alreadyExists = Devotee::where('mobile', $mobile)->exists() 
                || Temple::where('mobile', $mobile)->exists();
                
    if ($alreadyExists) {
        return response()->json([
            'status' => false,
            'message' => 'This mobile number is already registered'
        ]);
    }

    $otp    = rand(1000, 9999);

    // Save or Update OTP in DB
    OtpVerification::updateOrCreate(
        ['mobile' => $mobile],
        [
            'otp'         => $otp,
            'expires_at'  => now()->addMinutes(5),
            'attempts'    => 0,
            'is_verified' => false
        ]
    );

    // Get SMS Config
    $baseUrl    = config('sms.base_url');   // must include sendsms.php
    $apiKey     = config('sms.api_key');
    $sender     = config('sms.sender');
    $templateId = config('sms.template_id');

    if (!$baseUrl || !$apiKey || !$sender || !$templateId) {
        return response()->json([
            'status' => false,
            'message' => 'SMS configuration missing'
        ]);
    }

    // Prepare Message
    $message = "Jai Shankara, Your verification code is $otp Regards Kalady Sri Adi Shankara Madom,Telangana.
";

    $url = $baseUrl . "?apikey={$apiKey}"
        . "&mobile={$mobile}"
        . "&sendername={$sender}"
        . "&message=" . urlencode($message)
        . "&routetype=1"
        . "&tid={$templateId}";

    // Initialize CURL
    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 30,
    ]);

    $response   = curl_exec($curl);
    $curlError  = curl_error($curl);
    $httpCode   = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    // If CURL error
    if ($curlError) {
        return response()->json([
            'status' => false,
            'message' => 'Curl Error: ' . $curlError
        ]);
    }

    // If HTTP error
    if ($httpCode != 200) {
        return response()->json([
            'status' => false,
            'message' => 'HTTP Error Code: ' . $httpCode
        ]);
    }

    // Check SMS API success
    if (str_contains($response, 'Status:1')) {
        return response()->json([
            'status' => true,
            'message' => 'OTP sent successfully',
            'api_response' => $response
        ]);
    } else {
        return response()->json([
            'status' => false,
            'message' => 'SMS sending failed',
            'api_response' => $response
        ]);
    }
}

public function verifyOtp(Request $request)
{
    $request->validate([
        'mobile' => 'required|digits:10',
        'otp' => 'required|digits:4'
    ]);

    $record = OtpVerification::where('mobile', $request->mobile)->first();

    if (!$record) {
        return back()->withErrors(['otp' => 'OTP not found']);
    }

    // Check expiry
    if (now()->greaterThan($record->expires_at)) {
        return back()->withErrors(['otp' => 'OTP expired']);
    }

    // Limit attempts
    if ($record->attempts >= 3) {
        return back()->withErrors(['otp' => 'Too many attempts. Try again later.']);
    }

    // Check OTP
    if ($record->otp == $request->otp) {

        $record->update([
            'is_verified' => true
        ]);

        session(['mobile_verified' => $request->mobile]);

        return redirect()->route('devotees.register');
    }

    // Increase attempts
    $record->increment('attempts');

    return back()->withErrors(['otp' => 'Invalid OTP']);
}

public function page2()
{
    if (!session()->has('mobile_verified')) {
        return redirect()->route('otp.page');
    }

    return view('devotees.register');
}
}
