<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
 use App\Models\Devotee;
 use App\Models\Brochure;
 use App\Models\Committee;
 use App\Models\GuestGroup;
use App\Models\SpecialGuest;
 use App\Models\Sponsor;
 
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
     public function contact()
{
    return view('subpages.contact'); // points to resources/views/subpages/contact.blade.php
}
     
    public function sangamam()
{
    return view('subpages.adwaithasangamam'); // points to resources/views/subpages/contact.blade.php
}
 
    public function sabha()
{
    return view('subpages.adwaithasabha'); // points to resources/views/subpages/contact.blade.php
}

   
public function index(Request $request)
{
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

    return view('home', compact(
        'kanniCount',
        'swamiCount',
        'guruCount',
        'coordinatorCount',
        'ayyappaGroundCount',
        'ayyappaGalleryCount',
        'soundaryaLahariCount'
    ));
}
public function coordinatorsList()
{
    $coordinators = Devotee::where('is_coordinator_willing', 2)
        ->select('id', 'name', 'photo', 'mobile')
        ->with('address.mandal:id,name') // adjust relation/column names
        ->get()
        ->map(function ($d) {
            return [
                'id'     => $d->id,
                'name'   => $d->name,
                'photo'  => $d->photo,
                'mobile' => $d->mobile,
                'mandal' => $d->address->mandal->name ?? null,
            ];
        });

    return response()->json($coordinators);
}
public function kotinamarchana()
{
    
    return view('subpages.kotinamarchana');
}

public function soundaryaparayanam()
{
    
    return view('subpages.soundarya');
}
 public function yathra()
{
    return view('subpages.yathra');
}

public function updates()
{
    $brochures = Brochure::active()->orderBy('sort_order')->latest()->paginate(12);

    return view('subpages.updates', compact('brochures'));
}

public function updateShow($id)
{
    $brochure = Brochure::active()->findOrFail($id);

    $others = Brochure::active()
        ->where('id', '!=', $brochure->id)
        ->orderBy('sort_order')->latest()
        ->take(5)->get();

    return view('subpages.update-show', compact('brochure', 'others'));
}

public function committees()
{
    // Core committees have their own page (see coreCommittees), so they're left out here
    $committees = Committee::active()->core(false)->ordered()
        ->with(['members' => fn ($q) => $q->where('is_active', true)])
        ->get()
        ->filter(fn ($c) => $c->members->count());

    $coreCount = $this->coreCommitteeQuery()->count();

    return view('subpages.committees', compact('committees', 'coreCount'));
}

public function coreCommittees()
{
    $cores = $this->coreCommitteeQuery()->get();

    return view('subpages.core-committees', compact('cores'));
}

public function coreCommittee(Committee $committee)
{
    abort_unless($committee->is_core && $committee->is_active, 404);

    $members = $committee->members()->where('is_active', true)->get(['id', 'name', 'designation']);
    $cores   = $this->coreCommitteeQuery()->get();

    return view('subpages.core-committee', compact('committee', 'members', 'cores'));
}

// Active core committees that have at least one active member, with that count
private function coreCommitteeQuery()
{
    $active = fn ($q) => $q->where('is_active', true);

    return Committee::active()->core()->ordered()
        ->whereHas('members', $active)
        ->withCount(['members' => $active]);
}

public function specialGuests()
{
    $guests = SpecialGuest::active()->ordered()->get();

    // One section per active group (in group order); guests without a group,
    // or in a hidden group, go to a final "Other Guests" section.
    $groups = GuestGroup::active()->ordered()->get()
        ->map(function ($group) use ($guests) {
            $group->setRelation('guests', $guests->where('guest_group_id', $group->id)->values());
            return $group;
        })
        ->filter(fn ($group) => $group->guests->count())
        ->values();

    $others = $guests->whereNotIn('guest_group_id', $groups->pluck('id'))->values();

    return view('subpages.special-guests', compact('guests', 'groups', 'others'));
}

public function sponsors()
{
    $all = Sponsor::active()->ordered()->get();

    // Every type that has entries (Sponsors, Partners); the category shows on each card.
    $sections = collect(Sponsor::TYPES)
        ->mapWithKeys(fn ($t) => [$t => $all->where('type', $t)])
        ->filter(fn ($items) => $items->count());

    return view('subpages.sponsors', compact('sections'));
}

}