<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Auth\Admin\{LoginController,RegisterController};
use App\Http\Controllers\Admin\{
    MandalController,
    ComplaintController,
    DesignationController,
    EventController,
    GroupController,
    HomeController,
    MembershipController,
    NumberController,
    ProfileController,
    DevoteeRegistrationController,
    SettingController,
    SkillController,
    CoordinatorController,
    BrochureController,
    CommitteeController,
    CommitteeMemberController,
    SpecialGuestController,
    GuestGroupController,
    SponsorController,
    CountAdjustmentController
};
use App\Http\Controllers\Admin\DevoteeTempleController;
use App\Http\Controllers\Admin\AttendanceReportController;
use App\Http\Controllers\Admin\AdminIdCardController;

use App\Models\Devotee;
use App\Http\Controllers\DevoteeAuthController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\TempleController;
use App\Http\Controllers\PassController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', function () {
    $kanniCount  = Devotee::where('devotee_type_id', 1)->count();
    $swamiCount  = Devotee::where('devotee_type_id', 2)->count();
    $guruCount   = Devotee::where('devotee_type_id', 3)->count();
    $coordinatorCount = Devotee::where('is_coordinator_willing', 2)->count();
    $ayyappaGroundCount = Devotee::where('attending_for', 'Koti Namarchana')
        ->where('slot_location', 'Ground')
        ->count();
    $ayyappaGalleryCount = Devotee::where('attending_for', 'Koti Namarchana')
        ->where('slot_location', 'Gallery')
        ->count();
    $soundaryaLahariCount = Devotee::where('attending_for', 'Soundarya Lahari Parayanam')->count();

    // Add the admin-set number (Admin > Website Counts) to the real ground count
    $extra = \App\Models\CountAdjustment::current();
    $ayyappaGroundCount   = $extra->apply('ground', $ayyappaGroundCount);
    $brochures = \App\Models\Brochure::active()->orderBy('sort_order')->latest()->take(3)->get();
    $sponsors = \App\Models\Sponsor::active()->ordered()->get();
    return view('welcome', compact(
        'brochures',
        'sponsors',
        'kanniCount',
        'swamiCount',
        'guruCount',
        'coordinatorCount',
        'ayyappaGroundCount',
        'ayyappaGalleryCount',
        'soundaryaLahariCount'
    ));
})->name('welcome');

Route::get('/coordinators', function () {
    $coordinators = \App\Models\Devotee::where('is_display', true)
        ->with(['address.district', 'address.mandal', 'devoteeType', 'coordinator'])
        ->orderBy('display_order')
        ->paginate(20);
    return view('coordinators', compact('coordinators'));
})->name('coordinators.page');

// NEW — search endpoint used by the AJAX search box on the coordinators page
Route::get('/coordinators/search', function (\Illuminate\Http\Request $request) {
    $query = trim($request->get('q', ''));

    if ($query === '') {
        // Empty search — return the normal full display list
        $devotees = \App\Models\Devotee::with(['devoteeType', 'address.district', 'address.mandal', 'coordinator'])
            ->where('is_display', true)
            ->orderBy('display_order', 'asc')
            ->get();

        return response()->json([
            'type'  => 'default',
            'count' => $devotees->count(),
            'html'  => view('coordinators._cards', ['coordinators' => $devotees])->render(),
        ]);
    }

    // 1) Try name / mobile FIRST (within the public display list)
    $nameMobileMatches = \App\Models\Devotee::with(['devoteeType', 'address.district', 'address.mandal', 'coordinator'])
        ->where('is_display', true)
        ->where(function ($q) use ($query) {
            $q->where('name', 'like', "%{$query}%")
              ->orWhere('mobile', 'like', "%{$query}%");
        })
        ->orderBy('display_order', 'asc')
        ->get();

    if ($nameMobileMatches->isNotEmpty()) {
        return response()->json([
            'type'  => 'name_mobile',
            'count' => $nameMobileMatches->count(),
            'html'  => view('coordinators._cards', ['coordinators' => $nameMobileMatches])->render(),
        ]);
    }

    // 2) No name/mobile hits — fall back to checking if it's a mandal name
    $mandalMatch = \App\Models\Mandal::where('name', 'like', "%{$query}%")->exists();

    if ($mandalMatch) {
        $devotees = \App\Models\Devotee::with(['devoteeType', 'address.district', 'address.mandal', 'coordinator'])
            ->where('is_coordinator_willing', 2)
            ->whereHas('address.mandal', function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->get();

        return response()->json([
            'type'  => 'mandal',
            'count' => $devotees->count(),
            'html'  => view('coordinators._cards', ['coordinators' => $devotees])->render(),
        ]);
    }

    // 3) Nothing matched either way
    return response()->json([
        'type'  => 'none',
        'count' => 0,
        'html'  => view('coordinators._cards', ['coordinators' => collect()])->render(),
    ]);
})->name('coordinators.search');
Route::get('/coordinators-list', [App\Http\Controllers\HomeController::class, 'coordinatorsList'])->name('coordinators.list');

Route::get('/contact', [App\Http\Controllers\HomeController::class, 'contact'])->name('contact');

Route::get('/adwaithasangamam', [App\Http\Controllers\HomeController::class, 'sangamam'])->name('sangamam');
Route::get('/adwaitha-yathra', [App\Http\Controllers\HomeController::class, 'yathra'])->name('yathra');
Route::get('/adwaithasabha', [App\Http\Controllers\HomeController::class, 'sabha'])->name('sabha');
Route::get('/kotinamarchana', [App\Http\Controllers\HomeController::class, 'kotinamarchana'])->name('kotinamarchana');
Route::get('/soundaryalahariparayanam', [App\Http\Controllers\HomeController::class, 'soundaryaparayanam'])->name('soundarya');
Route::get('/latest-updates', [App\Http\Controllers\HomeController::class, 'updates'])->name('updates.index');
Route::get('/latest-updates/{id}', [App\Http\Controllers\HomeController::class, 'updateShow'])->whereNumber('id')->name('updates.show');
Route::get('/organizing-committee', [App\Http\Controllers\HomeController::class, 'committees'])->name('committees.page');
Route::get('/organizing-committee/core', [App\Http\Controllers\HomeController::class, 'coreCommittees'])->name('core-committees.page');
Route::get('/organizing-committee/core/{committee}', [App\Http\Controllers\HomeController::class, 'coreCommittee'])->whereNumber('committee')->name('core-committee.page');
Route::get('/special-guests', [App\Http\Controllers\HomeController::class, 'specialGuests'])->name('guests.page');
Route::get('/partners-sponsors', [App\Http\Controllers\HomeController::class, 'sponsors'])->name('sponsors.page');
Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy-policy');

Route::get('/website/success', function () {
    return view('website.success');
})->name('website.success');

Route::get('/api/pincode/{pincode}', function ($pincode) {
    $response = Http::get("https://api.postalpincode.in/pincode/{$pincode}");
    return $response->json();
})->name('pincode.lookup');
// Route::resource('familyRegistration', RegistrationController::class);
Route::get('/devotees/register', [RegistrationController::class, 'showRegistration'])
    ->name('devotees.register');
Route::post('/Registration', [RegistrationController::class, 'store'])
    ->name('registration.store');
    Route::post('/TempleRegistration', [RegistrationController::class, 'storeTemple'])
    ->name('registration.storeTemple');
Route::get('/registerfor', [RegistrationController::class, 'create'])
    ->name('devotees.registerfor');


Route::post('/check-guruswami-slot', [RegistrationController::class, 'checkGuruswamiSlot'])
    ->name('check.guruswami.slot');


Route::post('/check-time-slot', [RegistrationController::class, 'checkTimeSlot'])->name('check.timeslot');

Route::post('/check-pincode-guruswami', [RegistrationController::class, 'checkPincodeGuruswami'])
    ->name('check.pincode.guruswami');
    
    
    Route::get('/devotees/coordinator-prompt', function () {
    return view('devotees.coordinator_prompt');
})->name('devotees.coordinator.prompt')->middleware('auth:devotee');

Route::post('/devotees/coordinator-decision', [DevoteeAuthController::class, 'coordinatorDecision'])
     ->name('devotees.coordinator.decision')->middleware('auth:devotee');
    Route::middleware('auth:devotee')->group(function () {
    Route::get('/mandal-members', [DevoteeAuthController::class, 'mandalMembers'])
        ->name('mandal.members');
});
    
Route::get('/registration/success', [RegistrationController::class, 'showSuccess'])->name('registration.success');
// Show the registered devotee details
Route::get('/temple-success/{id}', [RegistrationController::class, 'showTempleSuccess'])->name('temple.success');
Route::post('/temples/store-ajax', [TempleController::class, 'storeAjax'])
    ->name('temples.store.ajax');
Route::post('/send-otp', [RegistrationController::class, 'sendOtp'])->name('send.otp');
Route::post('/verify-otp', [RegistrationController::class, 'verifyOtp'])->name('verify.otp');
Route::get('/login/{social}',[App\Http\Controllers\Auth\LoginController::class,'socialLogin'])->where('social','twitter|facebook|google');
Route::get('/login/{social}/callback',[App\Http\Controllers\Auth\LoginController::class,'handleProviderCallback'])->where('social','twitter|facebook|google');

Route::get('/admin',[LoginController::class,'loginForm'])->name('admin.login-view');
Route::post('/admin',[LoginController::class,'adminLogin'])->name('admin.login');

Route::get('/admin/register',[RegisterController::class,'registerForm'])->name('admin.register-view');
Route::post('/admin/register',[RegisterController::class,'createAdmin'])->name('admin.register');
  Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
      
Auth::routes();

Route::middleware(['auth'])->group(function () {
      
});

Route::get('/verify/{id}', [DevoteeAuthController::class, 'verifyProfile'])
    ->name('devotee.verify');


Route::get('/login', [DevoteeAuthController::class, 'showLogin'])->name('devotee.login');
Route::post('/logout', [DevoteeAuthController::class, 'logout'])
    ->name('devotee.logout');
Route::post('/login/send-otp', [DevoteeAuthController::class, 'sendLoginOtp'])
    ->name('devotee.login.sendOtp');

Route::post('/login/verify-otp', [DevoteeAuthController::class, 'verifyLoginOtp'])
    ->name('devotee.login.verifyOtp');

Route::post('/devotee/resend-otp', [DevoteeAuthController::class,'resendLoginOtp'])
    ->name('devotee.login.resendOtp');

Route::get('/devotee/login/reset', [DevoteeAuthController::class,'resetLogin'])
    ->name('devotee.login.reset');

Route::post('/devotee/logout', [DevoteeAuthController::class, 'logout'])
    ->name('devotee.logout');
Route::get('/api/pincode/{pin}', function ($pin) {
    $response = \Illuminate\Support\Facades\Http::timeout(5)
                    ->get("https://api.postalpincode.io/pincode/{$pin}"); // ✅ .io not .in
    return $response->json();
});

Route::get('/mandals/district/{district}', [RegistrationController::class, 'byDistrict']);
Route::middleware(['auth:devotee'])->group(function () {
Route::get('/coordinators/mandal/{mandalId}', function ($mandalId) {
    $coordinators = \App\Models\Devotee::where('is_coordinator_willing', 2)
        ->whereHas('address', function ($q) use ($mandalId) {
            $q->where('mandal_id', $mandalId);
        })
        ->get(['id', 'name', 'mobile']);

    return response()->json($coordinators);
});
     Route::get('/devotee/dashboard',
        [DevoteeAuthController::class, 'dashboard']
    )->name('devotees.dashboard');

Route::post('/change-guru', [DevoteeAuthController::class,'changeGuru'])
->name('devotee.change.guru');
    // Generate Swami ID Card
    Route::post('/devotee/store-swami',
        [PassController::class, 'storeSwami']
    )->name('devotee.addSwami');
Route::put('/devotee/profile/update',[DevoteeAuthController::class,'updateProfile'])
->name('devotee.profile.update');
Route::post('/visitor-pass-store',[PassController::class,'storeVisitorPass'])->name('visitor.pass.store');

Route::get('/visitor-pass/{id}',[PassController::class,'showVisitorPass'])->name('visitor.pass.show');
    // Generate Visitor Pass
    Route::post('/devotee/store-visitor',
        [PassController::class, 'storeVisitorPass']
    )->name('visitor.pass.store');

});
Route::post('/store-guruswami-ajax',[DevoteeAuthController::class,'storeGuruAjax'])->name('store.guruswami.ajax');

Route::post('/devotee/store-ajax',[DevoteeAuthController::class,'storeAjax'])->name('devotee.store.ajax');


Route::get('/my-profile', [DevoteeAuthController::class, 'myProfile'])->name('my.profile');

Route::get('/download-idcard', [DevoteeAuthController::class, 'idcard'])->name('download.idcard');

Route::get('/devotees/upload-photo', [RegistrationController::class, 'uploadPhoto'])->name('devotees.uploadPhoto');
Route::post('/devotees/upload-photo', [RegistrationController::class, 'storePhoto'])->name('devotees.storePhoto');
Route::post('/devotees/upload-photo/skip', [RegistrationController::class, 'skipPhoto'])->name('devotees.skipPhoto');

Route::get('/swamidetails', [DevoteeAuthController::class, 'swamidetails'])->name('swami.details');

Route::get('/generatevisitorpass', [DevoteeAuthController::class, 'generatepass'])->name('generate.pass');

Route::get('/message', [DevoteeAuthController::class, 'communication'])->name('message.communication');

Route::middleware(['web','auth:admin'])->group(function () {



    Route::post('registrations/{id}/toggle-special-guest', [DevoteeRegistrationController::class, 'toggleSpecialGuest'])
    ->name('registrations.toggleSpecialGuest');
Route::post('registrations/{id}/toggle-sevasamithi', [DevoteeRegistrationController::class, 'toggleSevasamithi'])
    ->name('registrations.toggleSevasamithi');
Route::post('/admin/registrations/save-display', [DevoteeRegistrationController::class, 'saveDisplay'])
    ->name('registrations.saveDisplay');
Route::get('/mandals/by-district/{district}', [MandalController::class, 'byDistrict']);
Route::get('/admin/coordinators', [CoordinatorController::class, 'index'])->name('admin.coordinators.index');
Route::post('/admin/coordinators/{id}/approve', [CoordinatorController::class, 'approve'])->name('admin.coordinators.approve');
Route::post('/admin/coordinators/{id}/revoke', [CoordinatorController::class, 'revoke'])->name('admin.coordinators.revoke');

// Admin: download a devotee's ID card by mobile number / unique ID (no OTP)
Route::get('/admin/idcards', [AdminIdCardController::class, 'index'])->name('admin.idcards.index');
Route::get('/admin/idcards/{devotee}', [AdminIdCardController::class, 'show'])->name('admin.idcards.show');
Route::get('/admin/attendance', [AttendanceReportController::class, 'index'])->name('admin.attendance.index');
Route::get('/admin/attendance/export', [AttendanceReportController::class, 'export'])->name('admin.attendance.export');
Route::get('/admin/attendance/devotee/{devotee}', [AttendanceReportController::class, 'devotee'])->name('admin.attendance.devotee');
    Route::resource('registrations', DevoteeRegistrationController::class);
    Route::get('/all-members', [ResidenceResistrationController::class, 'allMembers'])->name('registrations.allMembers');
    Route::resource('events', EventController::class);
    Route::resource('complaints', ComplaintController::class);
    Route::post('/complaints/{id}/status', [ComplaintController::class, 'updateStatus'])->name('complaints.updateStatus');
    Route::resource('mandals', MandalController::class);
    Route::get('/members/print', [ResidenceResistrationController::class, 'printMembers'])->name('members.print');

    Route::get('/memberships', [MembershipController::class, 'index'])->name('memberships.index');

Route::get('/admin/groups',              [GroupController::class, 'index'])->name('admin.guruswami.groups');
Route::get('/admin/groups/{id}/members', [GroupController::class, 'show']) ->name('admin.groups.show');
    Route::resource('temples', DevoteeTempleController::class);
    
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');


    Route::resource('numbers', NumberController::class);

    Route::put('/families/{family}/update-image', [HomeController::class, 'updateImage'])->name('families.updateImage');

    Route::get('/admin/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::resource('skills', SkillController::class);
    Route::resource('brochures', BrochureController::class)->except(['show']);
    Route::get('/admin/website-counts', [CountAdjustmentController::class, 'index'])->name('count-adjustments.index');
    Route::put('/admin/website-counts', [CountAdjustmentController::class, 'update'])->name('count-adjustments.update');
    Route::prefix('admin')->group(function () {
        Route::resource('committees', CommitteeController::class)->except(['show']);
        Route::resource('committees.members', CommitteeMemberController::class)->except(['show']);
        Route::resource('guest-groups', GuestGroupController::class)->except(['show'])->parameters(['guest-groups' => 'group']);
        Route::resource('special-guests', SpecialGuestController::class)->except(['show'])->parameters(['special-guests' => 'guest']);
        Route::resource('sponsors', SponsorController::class)->except(['show']);
    });
    Route::resource('groups', GroupController::class);
    Route::resource('designations', DesignationController::class);

    Route::resource('profiles', ProfileController::class);
    Route::put('/profiles/{id}/updatepassword', [ProfileController::class, 'updatepassword'])->name('profiles.updatepassword');

    Route::post('/translate-text', App\Http\Controllers\TextTranslator::class)->name('translate');
    Route::post('/translate', App\Http\Controllers\Translator::class)->name('translate');
    Route::get('/activity-log', App\Http\Controllers\UserActivitiesLog::class)->name('activity-log');
    Route::get('/help-center', App\Http\Controllers\HelpCenter::class)->name('help-center');

});

// WhatsApp bot: public, login-free entry pass page (separate from the website flow)
Route::get('/pass/{token}', [App\Http\Controllers\WhatsApp\PublicPassController::class, 'show'])->name('wa.pass.show');
Route::post('/pass/{token}/details', [App\Http\Controllers\WhatsApp\PublicPassController::class, 'updateDetails'])->middleware('throttle:10,1')->name('wa.pass.details');
