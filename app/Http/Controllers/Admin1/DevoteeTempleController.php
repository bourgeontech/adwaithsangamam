<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Devotee;
use App\Models\DevoteeType;
use App\Models\Temple;
use Illuminate\Http\Request;
use DB;

class DevoteeTempleController extends Controller
{
    
    public function index(Request $request)
{
    $query = Temple::query();

    // Search Filter
    if (!is_null($request->keyword)) {
        $keyword = $request->keyword;

        $query->where(function ($q) use ($keyword) {
            $q->where('name', 'like', '%' . $keyword . '%')
              ->orWhere('mobile', 'like', '%' . $keyword . '%')
              ->orWhere('state', 'like', '%' . $keyword . '%')
              ->orWhere('district', 'like', '%' . $keyword . '%')
              ->orWhere('pincode', 'like', '%' . $keyword . '%');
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
    $temple = Temple::findOrFail($id);

    return view('admin.temples.show', compact('temple'));
}


public function edit($id)
{
    $temple = Temple::findOrFail($id);

    return view('admin.temples.edit', compact('temple'));
}

public function update(Request $request, $id)
{
    $temple = Temple::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'mobile' => 'required',
        'address' => 'nullable',
    ]);

    $temple->name = $request->name;
    $temple->mobile = $request->mobile;
    $temple->address = $request->address;
    $temple->state = $request->state;
    $temple->district = $request->district;
    $temple->area = $request->area;
    $temple->pincode = $request->pincode;
    $temple->status = $request->status;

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