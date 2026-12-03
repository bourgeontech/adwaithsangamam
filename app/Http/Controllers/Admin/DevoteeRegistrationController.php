<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Devotee;
use App\Models\DevoteeType;
use App\Models\District;
use App\Models\Mandal;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;


class DevoteeRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */ 


    public function index(Request $request)
    {
        $query = Devotee::with('devoteeType');

        if (!is_null($request->keyword)) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', '%' . $keyword . '%')
                  ->orWhere('mobile', 'like', '%' . $keyword . '%')
                  ->orWhere('email', 'like', '%' . $keyword . '%')
                  ->orWhere('unique_number', 'like', '%' . $keyword . '%')
                  ->orWhere('attending_for', 'like', '%' . $keyword . '%')
                  ->orWhereHas('address', function($q) use ($keyword) {
                      $q->where('pincode', 'like', "%{$keyword}%");
                  })
                  ->orWhereHas('devoteeType', function ($subQuery) use ($keyword) {
                        $subQuery->where('name', 'like', '%' . $keyword . '%');
                  });
            });
        }

        if ($request->devotee_type_id) {
            $query->where('devotee_type_id', $request->devotee_type_id);
        }

        // Koti Kumkumarchana Online/Offline filter — other types never have
        // this column set, so filtering by it naturally only matches them.
        if ($request->filled('registration_mode')) {
            $query->where('registration_mode', $request->registration_mode);
        }

        $query->orderBy('created_at', 'desc');
        $devotees = $query->paginate(10)->withQueryString();

        $devoteeTypes = DevoteeType::all();

        // Highest display_order already saved — new ticks continue from here
        $maxDisplayOrder = Devotee::where('is_display', true)->max('display_order') ?? 0;

        return view('admin.registrations.index', compact('devotees', 'devoteeTypes', 'maxDisplayOrder'));
    }

 public function saveDisplay(Request $request)
    {
        $ids       = $request->input('ordered_ids', []);
        $startFrom = (int) $request->input('start_from', 0);
        $pageIds   = $request->input('page_ids', []);

        // Reset only the rows visible on the current page — don't touch other pages' picks
        if (!empty($pageIds)) {
            Devotee::whereIn('id', $pageIds)->update([
                'is_display'    => false,
                'display_order' => null,
            ]);
        }

        // Save newly ticked ones continuing from last saved order
        foreach ($ids as $position => $id) {
            Devotee::where('id', $id)->update([
                'is_display'    => true,
                'display_order' => $startFrom + $position + 1,
            ]);
        }

        return back()->with('success', count($ids) . ' devotee(s) marked for public display.');
    }


  
public function show($id)
{
    $devotee = Devotee::with([
        'address.district',
        'address.mandal',
        'devoteeType',
    ])->findOrFail($id);

    return view('admin.registrations.show', compact('devotee'));
}

public function edit($id)
{
    $devotee   = Devotee::with('address')->findOrFail($id);
    $types     = DevoteeType::all();
    $districts = District::orderBy('name')->get();
    $mandals   = Mandal::orderBy('name')->get();

    // ✅ Koti Namarchana time slots
    $timeSlots = [
        '10:00-12:00 pm' => '10:00 AM',
    ];

    // ✅ NEW: Devotee-only time slots
    $devoteeTimeSlots = [
        '08:00-12:00 pm' => '08:00 AM – 12:00 PM',
        '01:00-05:00 pm' => '01:00 PM – 05:00 PM',
    ];

    // ✅ Only approved coordinators (is_coordinator_willing = 2), exclude self
    $coordinators = Devotee::where('is_coordinator_willing', 2)
                           ->where('id', '!=', $id)
                           ->orderBy('name')
                           ->get(['id', 'name', 'mobile', 'unique_number']);

    return view('admin.registrations.edit', compact(
        'devotee', 'types', 'timeSlots', 'devoteeTimeSlots', 'districts', 'mandals', 'coordinators'
    ));
}

public function update(Request $request, $id)
{
    $devotee = Devotee::with('address')->findOrFail($id);

    $request->validate([
        'name'                   => 'required|string|max:150',
        'age'                    => 'required|integer|min:12',
        'mobile'                 => 'required|string|max:20|unique:devotees,mobile,' . $id,
        'email'                  => 'nullable|email',
        'gender'                 => 'required|in:Male,Female,Other',
        'attending_for'          => 'nullable|string|max:255',
        'no_times_sabarimala'    => 'nullable|integer|min:0',
        'time_slot'              => 'nullable|string|max:20',
        'slot_location'          => 'nullable|string|max:50',
        'devotee_type_id'        => 'nullable|exists:devotee_type,id',
        'is_coordinator_willing' => 'nullable|integer|in:0,1,2',
        'coordinator_id'         => 'nullable',
        'photo'                  => 'nullable|image|max:5120',
        'status'                 => 'nullable|boolean',
        'address.house_name'     => 'nullable|string|max:255',
        'address.street_name'    => 'nullable|string|max:255',
        'address.state'          => 'nullable|string|max:255',
        'address.district_id'    => 'nullable|exists:districts,id',
        'address.mandal_id'      => 'nullable|exists:mandals,id',
    ]);

    // ✅ Capture coordinator status BEFORE fill/save
    $oldCoordinatorStatus = (int) $devotee->is_coordinator_willing;

    // ✅ Handle photo upload
    if ($request->hasFile('photo')) {
        if ($devotee->photo && file_exists(public_path($devotee->photo))) {
            unlink(public_path($devotee->photo));
        }
        $photo     = $request->file('photo');
        $photoName = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
        $photo->move(public_path('uploads/devotees'), $photoName);
        $devotee->photo = 'uploads/devotees/' . $photoName;
    }

    // ✅ Handle id_proof upload
    if ($request->hasFile('id_proof')) {
        if ($devotee->id_proof && file_exists(public_path($devotee->id_proof))) {
            unlink(public_path($devotee->id_proof));
        }
        $proof     = $request->file('id_proof');
        $proofName = time() . '_' . uniqid() . '.' . $proof->getClientOriginalExtension();
        $proof->move(public_path('uploads/devotees'), $proofName);
        $devotee->id_proof = 'uploads/devotees/' . $proofName;
    }

    // ✅ Fill devotee fields
    $devotee->fill($request->only([
        'name', 'age', 'mobile', 'email', 'gender',
        'attending_for', 'no_times_sabarimala', 'time_slot', 'slot_location',
        'devotee_type_id', 'guruswamy_id', 'pedda_guruswamy_id',
        'is_coordinator_willing', 'status', 'coordinator_id',
    ]));

    $devotee->save();

    /* ==============================
       COORDINATOR STATUS CHANGE HANDLING
    ============================== */
    $newCoordinatorStatus = (int) $request->input('is_coordinator_willing');

    $mandalId = $devotee->address->mandal_id
              ?? $request->input('address.mandal_id')
              ?? null;

    // ✅ Approved via edit page → retroactively assign all unassigned mandal members
    if ($oldCoordinatorStatus != 2 && $newCoordinatorStatus == 2 && $mandalId) {
        $unassigned = Devotee::whereNull('coordinator_id')
            ->where('id', '!=', $devotee->id)
            ->whereHas('address', function ($q) use ($mandalId) {
                $q->where('mandal_id', $mandalId);
            })
            ->take(114)
            ->get();

        foreach ($unassigned as $member) {
            $member->update(['coordinator_id' => $devotee->id]);
        }
    }

    // ✅ Revoked via edit page → clear all assigned members' coordinator_id
    if ($oldCoordinatorStatus == 2 && $newCoordinatorStatus != 2 && $mandalId) {
        Devotee::where('coordinator_id', $devotee->id)
            ->update(['coordinator_id' => null]);
    }

    // ✅ Update address with district_id and mandal_id
    $addressData = $request->input('address', []);
    $addressData = array_filter($addressData, fn($val) => !is_null($val) && $val !== '');

    if (!empty($addressData)) {
        $devotee->address()->updateOrCreate(
            ['devotee_id' => $devotee->id],
            $addressData
        );
    }

    return redirect()->route('registrations.show', $id)
        ->with('success', 'Devotee updated successfully.');
}
public function destroy($id)
{
    $devotee = Devotee::findOrFail($id);

    // Delete devotee address first
    DB::table('devotee_addresses')
        ->where('devotee_id', $id)
        ->delete();

    // Delete devotee
    $devotee->delete();

    return redirect()->route('registrations.index')
                     ->with('success', 'Devotee deleted successfully.');
}

public function toggleSpecialGuest($id)
{
    $devotee = Devotee::findOrFail($id);
    $devotee->is_special_guest = !$devotee->is_special_guest;
    $devotee->save();

    return response()->json([
        'status'            => true,
        'is_special_guest'  => $devotee->is_special_guest,
    ]);
}


public function toggleSevasamithi($id)
{
    $devotee = Devotee::findOrFail($id);
    $devotee->is_sevasamithi = !$devotee->is_sevasamithi;
    $devotee->save();

    return response()->json([
        'status'          => true,
        'is_sevasamithi'  => $devotee->is_sevasamithi,
    ]);
}

}
