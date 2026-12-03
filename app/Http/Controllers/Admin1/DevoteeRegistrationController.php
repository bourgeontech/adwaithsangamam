<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Devotee;
use App\Models\DevoteeType;

use Illuminate\Http\Request;
use DB;

class DevoteeRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */ 
// public function index(Request $request)
// {
//     $query = Devotee::with('devoteeType');

//     if (!is_null($request->keyword)) {
//         $keyword = $request->keyword;

//         $query->where(function ($q) use ($keyword) {
//             $q->where('name', 'like', '%' . $keyword . '%')
//               ->orWhere('phone', 'like', '%' . $keyword . '%')
//               ->orWhere('email', 'like', '%' . $keyword . '%')
//               ->orWhere('unique_number', 'like', '%' . $keyword . '%')

//               // ✅ Search by devotee type name
//               ->orWhereHas('devoteeType', function ($subQuery) use ($keyword) {
//                     $subQuery->where('name', 'like', '%' . $keyword . '%');
//               });
//         });
//     }

//     $query->orderBy('created_at', 'desc');

//     $devotees = $query->paginate(10);
//     $devotees->appends(['keyword' => $request->keyword]);

//     return view('admin.registrations.index', compact('devotees'));
// }

public function index(Request $request)
{
    $query = Devotee::with(['devoteeType', 'address']);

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

    // ðŸ”½ ADD THIS FILTER ALSO (you forgot here)
    if ($request->devotee_type_id) {
        $query->where('devotee_type_id', $request->devotee_type_id);
    }

    $query->orderBy('created_at', 'desc');

    $devotees = $query->paginate(10)->withQueryString();

    // âœ… THIS WAS MISSING
    $devoteeTypes = DevoteeType::all();

    return view('admin.registrations.index', compact('devotees', 'devoteeTypes'));
}
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */



    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
 public function show($id)
{
    $devotee = Devotee::with('devoteeType')->findOrFail($id);
    return view('admin.registrations.show', compact('devotee'));
}


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

     
   
   public function edit($id)
{
    $devotee = Devotee::with(['address', 'devoteeType'])->findOrFail($id);
    $types   = DevoteeType::all();
    // Load these from your DB or define them statically
    $timeSlots = ['morning' => 'Morning', 'afternoon' => 'Afternoon', 'evening' => 'Evening'];
    
    return view('admin.registrations.edit', compact('devotee', 'types', 'timeSlots'));
}

public function update(Request $request, $id)
{
    $devotee = Devotee::with('address')->findOrFail($id);

    $request->validate([
        'name'               => 'required|string|max:150',
        'age'                => 'required|integer|min:1',
        'mobile'             => 'required|string|max:20|unique:devotees,mobile,' . $id,
        'email'              => 'nullable|email',
        'gender'             => 'required|in:Male,Female,Other',
        'attending_for'      => 'nullable|string|max:255',
        'no_times_sabarimala'=> 'nullable|integer|min:0',
        'time_slot'          => 'nullable|string|max:20',
        'devotee_type_id'    => 'nullable|exists:devotee_type,id',
        'guruswamy_id'       => 'nullable|integer',
        'pedda_guruswamy_id' => 'nullable|integer',
        'photo'              => 'nullable|image|max:2048',
        'id_proof'           => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
        'status'             => 'nullable|boolean',
        // Address
        'address.house_name'  => 'nullable|string|max:255',
        'address.street_name' => 'nullable|string|max:255',
        'address.area'        => 'nullable|string|max:255',
        'address.district'    => 'nullable|string|max:255',
        'address.state'       => 'nullable|string|max:255',
        'address.pincode'     => 'nullable|string|max:10',
    ]);

    // Handle photo upload
    if ($request->hasFile('photo')) {
        if ($devotee->photo && file_exists(public_path($devotee->photo))) {
            unlink(public_path($devotee->photo));
        }
        $photo = $request->file('photo');
        $photoName = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
        $photo->move(public_path('uploads/devotees'), $photoName);
        $devotee->photo = 'uploads/devotees/' . $photoName;
    }

    // Handle id_proof upload
    if ($request->hasFile('id_proof')) {
        if ($devotee->id_proof && file_exists(public_path($devotee->id_proof))) {
            unlink(public_path($devotee->id_proof));
        }
        $proof = $request->file('id_proof');
        $proofName = time() . '_' . uniqid() . '.' . $proof->getClientOriginalExtension();
        $proof->move(public_path('uploads/devotees'), $proofName);
        $devotee->id_proof = 'uploads/devotees/' . $proofName;
    }

    $devotee->fill($request->only([
        'name', 'age', 'mobile', 'email', 'gender',
        'attending_for', 'no_times_sabarimala', 'time_slot',
        'devotee_type_id', 'guruswamy_id', 'pedda_guruswamy_id',
        'status',
    ]));
    $devotee->save();

    // Update or create address
    $addressData = $request->input('address', []);
    if (array_filter($addressData)) {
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

}
