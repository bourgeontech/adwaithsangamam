<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Mandal;
use Illuminate\Http\Request;

class MandalController extends Controller
{
    /**
     * List all mandals with search + district filter.
     */
    public function index(Request $request)
    {
        $districts = District::orderBy('name')->get();

        $query = Mandal::with('district');

        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        }

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhereHas('district', fn($d) => $d->where('name', 'like', "%{$keyword}%"));
            });
        }

        $mandals = $query->orderBy('name')->paginate(15);

        return view('admin.mandals.index', compact('mandals', 'districts'));
    }



public function byDistrict($districtId)
{
    $mandals = \App\Models\Mandal::where('district_id', $districtId)
                ->orderBy('name')
                ->get(['id', 'name']);

    return response()->json($mandals);
}
    /**
     * Show create form.
     */
    public function create()
    {
        $districts = District::orderBy('name')->get();
        return view('admin.mandals.create', compact('districts'));
    }

    /**
     * Store new mandal.
     */
    public function store(Request $request)
    {
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name'        => 'required|string|max:255',
        ]);

        Mandal::create($request->only('district_id', 'name'));

        return redirect()->route('mandals.index')
                         ->with('success', 'Mandal added successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(Mandal $mandal)
    {
        $districts = District::orderBy('name')->get();
        return view('admin.mandals.edit', compact('mandal', 'districts'));
    }

    /**
     * Update mandal.
     */
    public function update(Request $request, Mandal $mandal)
    {
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name'        => 'required|string|max:255',
        ]);

        $mandal->update($request->only('district_id', 'name'));

        return redirect()->route('mandals.index')
                         ->with('success', 'Mandal updated successfully.');
    }

    /**
     * Delete mandal.
     */
    public function destroy(Mandal $mandal)
    {
        $mandal->delete();

        return redirect()->route('mandals.index')
                         ->with('success', 'Mandal deleted successfully.');
    }
}