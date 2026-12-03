<?php

namespace App\Http\Controllers;

 use App\Models\Devotee;
  use App\Models\DevoteeAddress;
use App\Models\DevoteeType;
use Illuminate\Http\Request;
use App\Models\Temple;
use App\Models\Group;
use App\Models\Batch;
use App\Models\District;
use App\Models\Mandal;
use App\Models\OtpVerification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class RegistrationController extends Controller
{
    /**
     * Show registration form
     */
     
  public function create(Request $request)
{

    $districts = District::orderBy('name')->get();

    // This page is the start of every registration attempt, so it's the
    // single place that decides whether the next attempt is locked to a
    // type (e.g. the Koti Kumkumarchana badge) or free to pick any type.
    // Always set/clear here — never leave a lock from an earlier, possibly
    // abandoned attempt sitting in session for a later, unrelated visit.
    if ($request->filled('attending_for')) {
        session(['preselect_attending_for' => $request->attending_for]);
    } else {
        session()->forget('preselect_attending_for');
    }

    return view('devotees.registrationfor');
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
   $districts = District::orderBy('name')->get(); // ✅ ADD THIS
    // ðŸ”¹ Devotee counts
    $kanniCount = Devotee::where('devotee_type_id', 1)->count();
    $swamiCount = Devotee::where('devotee_type_id', 2)->count();
    $guruCount  = Devotee::where('devotee_type_id', 3)->count();

    // Carries the "attending_for" type picked before OTP verification
    // (e.g. the Koti Kumkumarchana badge on the home page) so it can be
    // pre-selected and locked on the form; cleared once store() succeeds.
    $preselectAttendingFor = session('preselect_attending_for');

    return view('devotees.register', compact(
        'guruswamis',
        'peddaGuruswamis',
        'temples',
        'kanniCount',
        'swamiCount',
        'guruCount',
            'districts',
        'preselectAttendingFor'
    ));
}



public function byDistrict($districtId)
{
    // The 150 cap only applies to Koti Namarchana, so this flags each
    // mandal's fullness rather than filtering server-side — this endpoint
    // is shared by every district→mandal dropdown (Koti Namarchana,
    // Soundarya/Sevadal/Devotee, and the Temple section), and only the Koti
    // Namarchana dropdown should actually hide full mandals.
    $mandals = \App\Models\Mandal::where('district_id', $districtId)
                ->orderBy('name')
                ->withCount(['devoteeAddresses as member_count' => function ($q) {
                    $q->whereHas('devotee', function ($d) {
                        $d->where('attending_for', 'Koti Namarchana')
                          ->where('time_slot', '10:00-12:00 pm');
                    });
                }])
                ->get(['id', 'name']);

    return response()->json($mandals->map(function ($m) {
        return [
            'id'      => $m->id,
            'name'    => $m->name,
            'is_full' => $m->member_count >= 150,
        ];
    }));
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

    // The registration type is locked when the devotee arrived via a
    // type-specific quick-register link (e.g. the Koti Kumkumarchana
    // badge); reject any attempt to submit a different type than that.
    $lockedAttendingFor = session('preselect_attending_for');
    if ($lockedAttendingFor && $request->attending_for !== $lockedAttendingFor) {
        return redirect()->route('devotees.register')
            ->withErrors(['attending_for' => 'Invalid registration type selected.']);
    }

    /* ==============================
       VALIDATION
    ============================== */
    // Koti Kumkumarchana doesn't ask for District / Temple-Samithi.
    // Photo is no longer collected on this form at all — it's now a
    // dedicated step right after registration (see the redirect at the
    // bottom of this method and RegistrationController@uploadPhoto).
    $isKotiKumkumarchana = $request->attending_for === 'Soundarya Lahari Parayanam';

    $rules = [
        'attending_for'     => 'required|in:Koti Namarchana,Soundarya Lahari Parayanam,Sevadal,Devotee',
        'state'             => 'required',
        'district_id'       => $isKotiKumkumarchana ? 'nullable' : 'required',
        'mandal_id'         => $isKotiKumkumarchana ? 'nullable' : 'required',
        'registration_mode' => $isKotiKumkumarchana ? 'required|in:Online,Offline' : 'nullable',
    ];

    if ($request->attending_for === 'Koti Namarchana') {
        $rules = array_merge($rules, [
            'name'                => 'required|string|max:150',
            'age'                 => 'required|integer|min:12',
            'gender'              => 'required|in:Male,Female',
            'no_times_sabarimala' => 'required|integer|min:0',
        ]);
    } else {
        $rules = array_merge($rules, [
            'name_soundarya'   => 'required|string|max:150',
            'age_soundarya'    => 'required|integer|min:12',
            'gender_soundarya' => 'required|in:Male,Female',
        ]);

        // ✅ NEW: Devotee-only optional time slot
        if ($request->attending_for === 'Devotee') {
            $rules['time_slot_devotee'] = 'nullable|in:08:00-12:00 pm,01:00-05:00 pm';
        }
    }

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return back()
            ->withErrors($validator)
            ->withInput();
    }

    // Enforce the per-mandal cap server-side. Previously this limit was only
    // ever checked by checkTimeSlot() — a client-side AJAX preview that shows
    // a warning but never actually blocks submission — so a mandal could
    // (and did) go over the cap if the devotee submitted anyway. This uses
    // the same counting logic as the preview — including the coordinator,
    // so this count always matches admin's "Total Members" number exactly.
    if ($request->attending_for === 'Koti Namarchana') {
        $mandalTotalLimit = 150;

        $mandalCount = Devotee::where('attending_for', 'Koti Namarchana')
            ->where('time_slot', '10:00-12:00 pm')
            ->whereHas('address', function ($q) use ($request) {
                $q->where('mandal_id', $request->mandal_id);
            })
            ->count();

        if ($mandalCount >= $mandalTotalLimit) {
            return back()
                ->withErrors(['mandal_id' => "Registrations are full for your Mandal ({$mandalTotalLimit}/{$mandalTotalLimit}). Please contact the helpline."])
                ->withInput();
        }
    }

    /* ==============================
       BUILD DATA
    ============================== */
    $attendingFor = $request->attending_for;

    $last         = Devotee::latest('id')->first();
    $number       = $last ? $last->id + 99 : 99;
    $uniqueNumber = 'KSMT' . str_pad($number, 5, '0', STR_PAD_LEFT) . 'AS';

    $data = [
        'attending_for' => $attendingFor,
        'mobile'        => $mobile,
        'email'         => $request->email,
        'photo'         => null, // collected afterward on the dedicated upload-photo step
        'temple_id'     => $request->temple_id,
        'unique_number' => $uniqueNumber,
        'status'        => 1,
    ];

    if ($request->attending_for === 'Koti Namarchana') {

        $data['name']                = $request->name;
        $data['age']                 = $request->age;
        $data['gender']              = $request->gender;
        $data['no_times_sabarimala'] = $request->no_times_sabarimala;
        $data['time_slot']           = '10:00-12:00 pm';

        $times = $request->no_times_sabarimala;

        $type = DevoteeType::where('min_count', '<=', $times)
            ->where(function ($q) use ($times) {
                $q->where('max_count', '>=', $times)
                  ->orWhereNull('max_count');
            })
            ->first();

        $data['devotee_type_id'] = $type->id ?? null;

    } else {
        $data['name']   = $request->name_soundarya;
        $data['age']    = $request->age_soundarya;

        $data['gender'] = $request->attending_for === 'Soundarya Lahari Parayanam'
            ? 'Female'
            : $request->gender_soundarya;

        // ✅ NEW: Save Devotee-only time slot (reuses existing time_slot column)
        if ($request->attending_for === 'Devotee') {
            $data['time_slot'] = $request->time_slot_devotee;
        }

        // ✅ NEW: Koti Kumkumarchana-only Online/Offline registration mode
        if ($request->attending_for === 'Soundarya Lahari Parayanam') {
            $data['registration_mode'] = $request->registration_mode;
        }
    }


    $devotee = DB::transaction(function () use ($data, $request) {

        $devotee = Devotee::create($data);

        DevoteeAddress::create([
            'devotee_id'  => $devotee->id,
            'state'       => $request->state,
            'district_id' => $request->district_id,
            'mandal_id'   => $request->mandal_id,
            'house_name'  => $request->house_name,
            'street_name' => $request->street_name,
        ]);



if (!empty($data['time_slot']) && $data['attending_for'] === 'Koti Namarchana') {

    // Age 60+ always goes to Gallery; every other Koti Namarchana devotee
    // (all ages below 60) goes to Ground — no capacity-based split anymore.
    $devotee->update([
        'slot_location' => ((int) $data['age'] >= 60) ? 'Gallery' : 'Ground',
    ]);

} elseif ($data['attending_for'] === 'Soundarya Lahari Parayanam') {

    // Same age rule as Koti Namarchana: 60+ goes to Gallery, below 60 is Ground.
    $devotee->update([
        'slot_location' => ((int) $data['age'] >= 60) ? 'Gallery' : 'Ground',
    ]);

} elseif (in_array($data['attending_for'], ['Sevadal', 'Devotee'])) {

    // ✅ Always Gallery (unchanged, regardless of Devotee's optional time slot)
    $devotee->update(['slot_location' => 'Gallery']);
}

// ✅ Find approved coordinator for this mandal
$coordinator = Devotee::where('is_coordinator_willing', 2)
    ->whereHas('address', function ($q) use ($request) {
        $q->where('mandal_id', $request->mandal_id);
    })
    ->first();

if ($coordinator) {
    $memberCount = Devotee::where('coordinator_id', $coordinator->id)->count();
    if ($memberCount < 150) {   // kept in sync with the mandal registration cap above
        $devotee->update(['coordinator_id' => $coordinator->id]);
    }
}

return $devotee;
});
    /* ==============================
       QR CODE
    ============================== */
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
    session()->forget('preselect_attending_for');

    // Photo is collected on a dedicated step right after registration, for
    // every registration type (the coordinator-prompt/ID-card redirect from
    // there is handled by storePhoto()/skipPhoto() below).
    return redirect()->route('devotees.uploadPhoto');
}

/**
 * Dedicated photo-upload step shown right after registration, for every
 * registration type. The main registration form no longer has a photo
 * field at all — this is now the only place a devotee can upload one, and
 * the ID card page redirects back here if it's still missing.
 */
public function uploadPhoto()
{
    $devotee = Auth::guard('devotee')->user();

    if (!$devotee) {
        return redirect()->route('devotee.login');
    }

    // Already uploaded — move on. (Skipping earlier does NOT bypass this: a
    // devotee with no photo is asked again every time they come back here.)
    if (!empty($devotee->photo)) {
        return redirect()->route('download.idcard');
    }

    return view('devotees.upload-photo', compact('devotee'));
}

/**
 * Devotee chose "Skip for now" on the upload-photo step. Flagged in the
 * session (not on the devotee record) so the ID card page lets them through
 * without a photo just for this visit — a fresh login later asks again.
 */
public function skipPhoto()
{
    $devotee = Auth::guard('devotee')->user();

    if (!$devotee) {
        return redirect()->route('devotee.login');
    }

    session(['devotee_photo_skip_allowed' => true]);
    $devotee->update(['photo_skipped' => 1]);

    /* ==============================
       COORDINATOR PROMPT (Guruswami type only)
    ============================== */
    if ($devotee->devotee_type_id == 3) {

        $devotee->loadMissing('address');
        $mandalId = $devotee->address->mandal_id ?? null;

        $alreadyHasCoordinator = $mandalId && Devotee::where('is_coordinator_willing', 2)
            ->whereHas('address', function ($q) use ($mandalId) {
                $q->where('mandal_id', $mandalId);
            })
            ->exists();

        if (!$alreadyHasCoordinator) {
            return redirect()->route('devotees.coordinator.prompt');
        }
    }

    return redirect()->route('download.idcard');
}


public function storePhoto(Request $request)
{
    $devotee = Auth::guard('devotee')->user();

    if (!$devotee) {
        return redirect()->route('devotee.login');
    }

    $request->validate([
        'photo' => 'required|image|mimes:jpeg,jpg,png',
    ]);

    $photoBase = time() . '_' . uniqid();
    $destDir   = public_path('uploads/devotees');
    $cropped   = false;

    // Crop whatever the devotee uploads into the passport-size frame shown
    // on the upload page (3.5cm x 4.5cm, i.e. a 7:9 ratio) instead of
    // rejecting photos that don't already match that shape.
    if (extension_loaded('gd')) {

        // A full-resolution phone-camera photo can take 50-100MB+ of memory
        // for GD to decode, which can exceed a shared host's default
        // memory_limit even though the exact same photo works fine locally
        // with a more generous one. Raise it just for this request.
        @ini_set('memory_limit', '512M');

        try {
            $source    = $request->file('photo')->getRealPath();
            $imageInfo = getimagesize($source);

            if ($imageInfo) {
                $srcWidth  = $imageInfo[0];
                $srcHeight = $imageInfo[1];

                $srcImage = match ($imageInfo[2]) {
                    IMAGETYPE_JPEG => imagecreatefromjpeg($source),
                    IMAGETYPE_PNG  => imagecreatefrompng($source),
                    default        => null,
                };

                if ($srcImage) {
                    $targetWidth  = 420;
                    $targetHeight = 540;
                    $targetRatio  = $targetWidth / $targetHeight;
                    $srcRatio     = $srcWidth / $srcHeight;

                    if ($srcRatio > $targetRatio) {
                        $cropHeight = $srcHeight;
                        $cropWidth  = (int) round($srcHeight * $targetRatio);
                        $cropX      = (int) round(($srcWidth - $cropWidth) / 2);
                        $cropY      = 0;
                    } else {
                        $cropWidth  = $srcWidth;
                        $cropHeight = (int) round($srcWidth / $targetRatio);
                        $cropX      = 0;
                        $cropY      = (int) round(($srcHeight - $cropHeight) / 2);
                    }

                    $destImage = imagecreatetruecolor($targetWidth, $targetHeight);
                    imagecopyresampled(
                        $destImage, $srcImage,
                        0, 0, $cropX, $cropY,
                        $targetWidth, $targetHeight,
                        $cropWidth, $cropHeight
                    );
                    imagejpeg($destImage, $destDir . '/' . $photoBase . '.jpg', 90);
                    imagedestroy($destImage);
                    imagedestroy($srcImage);
                    $cropped = true;
                }
            }
        } catch (\Throwable $e) {
            $cropped = false;
        }
    }

    if ($cropped) {
        $photoName = $photoBase . '.jpg';
    } else {
        // Cropping unavailable or failed for any reason — save the photo
        // as-is rather than failing the upload.
        $photoName = $photoBase . '.' . $request->photo->extension();
        $request->photo->move($destDir, $photoName);
    }

    $devotee->update(['photo' => 'uploads/devotees/' . $photoName]);

    /* ==============================
       COORDINATOR PROMPT (Guruswami type only)
    ============================== */
    if ($devotee->devotee_type_id == 3) {

        $devotee->loadMissing('address');
        $mandalId = $devotee->address->mandal_id ?? null;

        $alreadyHasCoordinator = $mandalId && Devotee::where('is_coordinator_willing', 2)
            ->whereHas('address', function ($q) use ($mandalId) {
                $q->where('mandal_id', $mandalId);
            })
            ->exists();

        if (!$alreadyHasCoordinator) {
            return redirect()->route('devotees.coordinator.prompt');
        }
    }

    return redirect()->route('download.idcard');
}



public function checkTimeSlot(Request $request)
{
    $times    = (int) $request->times;
    $mandalId = $request->mandal_id;
    $age      = $request->age !== null ? (int) $request->age : null;

    $type = DevoteeType::where('min_count', '<=', $times)
        ->where(function ($q) use ($times) {
            $q->where('max_count', '>=', $times)
              ->orWhereNull('max_count');
        })
        ->first();

    $typeId = $type->id ?? null;

    if (!$typeId || !$mandalId) {
        return response()->json(['status' => 'ok']);
    }

    // Ground vs Gallery is decided purely by age (see below) — this is just
    // the overall per-mandal registration cap, nothing to do with a
    // ground-specific or gallery-specific sub-limit.
    $totalLimit = 150;

    // ✅ Real seat occupancy — includes age 60+ (they do occupy a Gallery seat)
    // and the mandal's coordinator (they're a registered member too), so this
    // always matches admin's "Total Members" number exactly.
    $totalCount = \App\Models\Devotee::where('time_slot', '10:00-12:00 pm')
        ->whereHas('address', function ($q) use ($mandalId) {
            $q->where('mandal_id', $mandalId);
        })
        ->count();

    if ($totalCount >= $totalLimit) {
        return response()->json([
            'status'  => 'error',
            'message' => "Registrations are full for your Mandal ({$totalLimit}/{$totalLimit}). Please contact the helpline.",
        ]);
    }

    $remaining = max(0, $totalLimit - $totalCount);

    // ✅ Age 60+ always goes to Gallery, but still counts toward the total above
    if ($age !== null && $age >= 60) {
        return response()->json([
            'status'    => 'ok',
            'message'   => "Your seat location: <strong>Gallery</strong> (devotees aged 60+ are always seated in Gallery) | Slots used: {$totalCount}/{$totalLimit} | {$remaining} seats remaining.",
            'count'     => $totalCount,
            'location'  => 'Gallery',
            'remaining' => $remaining,
        ]);
    }

    // Age 60+ is handled above; every other age (all ages below 60) is Ground.
    $location = 'Ground';

    return response()->json([
        'status'    => 'ok',
        'message'   => "Your seat location: <strong>{$location}</strong> | Slots used: {$totalCount}/{$totalLimit} | {$remaining} seats remaining.",
        'count'     => $totalCount,
        'location'  => $location,
        'remaining' => $remaining,
    ]);
}








public function storeTemple(Request $request)
{
    $mobile = session('mobile_verified');
    if (!$mobile) {
        return redirect()->route('devotees.register')
            ->withErrors(['mobile' => 'Mobile verification required.']);
    }

    $request->validate([
        'temple_name'        => 'required|string|max:255',
        'temple_photo'       => 'required|image|mimes:jpeg,jpg,png|min:5|max:5048',
        'temple_district_id' => 'required|exists:districts,id',
        'temple_mandal_id'   => 'required|exists:mandals,id',
      
        'temple_address'     => 'required|string',
    ]);

    $photoPath = null;
    if ($request->hasFile('temple_photo')) {
        $photoName = time().'_'.uniqid().'.'.$request->temple_photo->extension();
        $request->temple_photo->move(public_path('uploads/temples'), $photoName);
        $photoPath = 'uploads/temples/'.$photoName;
    }

    $temple = Temple::create([
        'name'        => $request->temple_name,
        'photo'       => $photoPath,
        'mobile'      => $mobile,
        'state'       => 'Telangana',
        'district_id' => $request->temple_district_id,
        'mandal_id'   => $request->temple_mandal_id,
       
        'address'     => $request->temple_address,
    ]);

    session()->forget('mobile_verified');

    return redirect()->route('temple.success', $temple->id)
        ->with('success', 'Temple added successfully');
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
    CURLOPT_URL            => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
    CURLOPT_VERBOSE        => true,         // ← Enable verbose logging
]);

// Capture verbose output
$verbose = fopen('php://temp', 'w+');
curl_setopt($curl, CURLOPT_STDERR, $verbose);

$response  = curl_exec($curl);
$curlError = curl_error($curl);
$httpCode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
$curlInfo  = curl_getinfo($curl);          // ← Full connection info

// Log everything
rewind($verbose);
$verboseLog = stream_get_contents($verbose);
\Log::error('SMS Debug', [
    'url'        => $url,
    'http_code'  => $httpCode,
    'curl_error' => $curlError,
    'curl_info'  => $curlInfo,
    'verbose'    => $verboseLog,
    'response'   => $response,
]);

curl_close($curl);

if ($curlError) {
    return response()->json([
        'status'     => false,
        'message'    => 'Curl Error: ' . $curlError,
        'debug_url'  => $url,              // ← See exact URL in response
        'curl_info'  => $curlInfo,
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
        'otp' => 'required|digits:4',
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
