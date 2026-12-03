<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Devotee;
  use App\Models\DevoteeAddress;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class PassController extends Controller
{
public function storeVisitorPass(Request $request)
{
    $request->validate([
        'visitor_name' => 'required|string|max:150',
        'mobile'       => 'nullable|string|max:20',
        'age'          => 'required|integer',
        'gender'       => 'required|string',
        'time_slot'    => 'required|string'
    ]);

    $devotee = Auth::guard('devotee')->user();

    $passNumber = 'VP-' . rand(10000,99999);

    $id = DB::table('visitor_passes')->insertGetId([
        'visitor_name' => $request->visitor_name,
        'mobile'       => $request->mobile,
        'age'          => $request->age,
        'gender'       => $request->gender,
        'time_slot'    => $request->time_slot,
        'pass_number'  => $passNumber,
        'referred_person_id' => $devotee->id,
        'created_at'   => now(),
        'updated_at'   => now()
    ]);

    $visitor = DB::table('visitor_passes')->where('id',$id)->first();

    return redirect()
        ->route('devotees.dashboard')
        ->with('visitor',$visitor);
}
public function showVisitorPass($id)
{
    $visitor = DB::table('visitor_passes')->where('id',$id)->first();

    return view('devotees.visitor-pass',compact('visitor'));
}

}