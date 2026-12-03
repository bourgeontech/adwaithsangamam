<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\Family;
use App\Models\Member;
use App\Models\Devotee;
use App\Models\DevoteeType;
use DB;



class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth:admin');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */



public function index(Request $request)
{
    // -----------------------------
    // 🔢 Devotee Counts (Dashboard)
    // -----------------------------
    $totalDevotees = Devotee::count();

    $kanniSwamiCount = Devotee::whereHas('devoteeType', function($q) {
        $q->where('name', 'Kanni Swami');
    })->count();

    $guruSwamiCount = Devotee::whereHas('devoteeType', function($q) {
        $q->where('name', 'Guruswami');
    })->count();

    $peddaGuruswamiCount = Devotee::whereHas('devoteeType', function($q) {
        $q->where('name', 'Pedda Guruswami');
    })->count();

    $SwamiCount = Devotee::whereHas('devoteeType', function($q) {
        $q->where('name', 'Swami');
    })->count();

    // ✅ NEW: Today's Registration
    $todayCount = Devotee::whereDate('created_at', Carbon::today())->count();

    // -----------------------------
    // 📋 Devotee List
    // -----------------------------
    $query = Devotee::with('devoteeType');

    if ($request->keyword) {
        $query->where(function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->keyword . '%')
              ->orWhere('phone', 'like', '%' . $request->keyword . '%')
              ->orWhere('email', 'like', '%' . $request->keyword . '%')
              ->orWhereHas('devoteeType', function ($q2) use ($request) {
                  $q2->where('name', 'like', '%' . $request->keyword . '%');
              });
        });
    }

    if ($request->devotee_type_id) {
        $query->where('devotee_type_id', $request->devotee_type_id);
    }

    $devotees = $query->paginate(10);

    $devoteeTypes = DevoteeType::all();
    
$devoteesCount = Devotee::where('attending_for', 'Devotee')->count();

$sevadalCount = Devotee::where('attending_for', 'Sevadal')->count();

$soundaryaCount = Devotee::where('attending_for', 'Soundarya Lahari Parayanam')->count();
    // ✅ PASS NEW VARIABLES HERE
    return view('admin.home', compact(
        'totalDevotees',
        'kanniSwamiCount',
        'guruSwamiCount',
        'peddaGuruswamiCount',
        'SwamiCount',
        'todayCount',
        'devotees',
        'devoteeTypes',
         'devoteesCount',
    'sevadalCount',
    'soundaryaCount'
    
    ));
}

    public function updateImage(Request $request, Family $family)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($family->image && file_exists(public_path($family->image))) {
            unlink(public_path($family->image));
        }

        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('storage/family_images'), $imageName);

        $family->image = 'storage/family_images/' . $imageName;
        $family->save();

        return back()->with('success', 'Family image updated successfully.');
    }


public function guruswamiGroups()
{
    $guruswamis = Devotee::where('devotee_type_id', 3)
        ->withCount([
            'groupMembers as kanni_count' => function ($q) {
                $q->where('devotee_type_id', 1);
            },
            'groupMembers as swami_count' => function ($q) {
                $q->where('devotee_type_id', 2);
            },
            'groupMembers as total_count'
        ])
        ->paginate(10);

    return view('admin.guruswami-groups', compact('guruswamis'));
}
    public function viewGuruswamiGroup($id)
{
    $guru = Devotee::where('id', $id)
        ->where('devotee_type_id', 3)
        ->firstOrFail();

    $members = Devotee::where('guruswamy_id', $id)->get();

    return view('admin.guruswami-group-view', compact('guru', 'members'));
}
}
