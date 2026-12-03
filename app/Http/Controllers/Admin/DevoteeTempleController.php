<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Devotee;
use App\Models\DevoteeType;
use App\Models\Temple;
use App\Models\District;
use App\Models\Mandal;
use Illuminate\Http\Request;
use DB;

class DevoteeTempleController extends Controller
{
    
public function index(Request $request)
{
    $query = Temple::with('district', 'mandal');

    // Search Filter
    if (!is_null($request->keyword)) {
        $keyword = $request->keyword;
        $query->where(function ($q) use ($keyword) {
            $q->where('name', 'like', '%' . $keyword . '%')
              ->orWhere('mobile', 'like', '%' . $keyword . '%')
              ->orWhere('state', 'like', '%' . $keyword . '%')
              ->orWhereHas('district', function ($dq) use ($keyword) {
                  $dq->where('name', 'like', '%' . $keyword . '%');
              })
              ->orWhereHas('mandal', function ($mq) use ($keyword) {
                  $mq->where('name', 'like', '%' . $keyword . '%');
              });
        });
    }

    // Status Filter (Optional - based on your table schema)
    if ($request->has('status') && $request->status !== null) {
        $query->where('status', $request->status);
    }

    $query->orderBy('created_at', 'desc');
    $temples = $query->paginate(10)->withQueryString();

    return view('admin.temples.index', compact('temples'));
}

public function show($id)
{
    $temple = Temple::with('district', 'mandal')->findOrFail($id);
    return view('admin.temples.show', compact('temple'));
}

public function edit($id)
{
    $temple = Temple::with('district', 'mandal')->findOrFail($id);
    $districts = District::all();
    return view('admin.temples.edit', compact('temple', 'districts'));
}

public function update(Request $request, $id)
{
    $temple = Temple::findOrFail($id);

    $request->validate([
        'name'        => 'required',
        'mobile'      => 'required',
        'address'     => 'nullable',
        'district_id' => 'required|exists:districts,id',
        'mandal_id'   => 'nullable|exists:mandals,id',
    ]);

    $temple->name        = $request->name;
    $temple->mobile       = $request->mobile;
    $temple->address      = $request->address;
    $temple->state        = $request->state;
    $temple->district_id  = $request->district_id;
    $temple->mandal_id    = $request->mandal_id;

    $temple->status       = $request->status;

    // Photo Upload
    if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $filename = time().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads/temples'), $filename);
        $temple->photo = 'uploads/temples/'.$filename;
    }

    $temple->save();

    return redirect()->route('temples.index')->with('success', 'Temple updated successfully');
}
}