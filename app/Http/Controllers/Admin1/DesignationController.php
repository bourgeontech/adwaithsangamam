<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Designation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DesignationController extends Controller
{
    public function index(Request $request)
    {
        $query = Designation::query();
    
        if ($request->has('keyword') && !empty($request->keyword)) {
            $search = $request->keyword;
            $query->where('name', 'LIKE', "%{$search}%");
        }
    
        $designations = $query->latest()->paginate(10);
    
        return view('admin.designations.index', compact('designations'));
    }
    

    public function create()
    {
        return view('admin.designations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Designation::create([
            'name' => $validated['name'],
        ]);

        return redirect()->route('designations.index')->with('success', 'Designation created successfully!');
    }

    public function edit($id)
    {
        $designation = Designation::findOrFail($id);
        return view('admin.designations.edit', compact('designation'));
    }    

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $designation = Designation::findOrFail($id);

        $designation->name = $request->name;

        $designation->save();

        return redirect()->route('designations.index')->with('success', 'Designation updated successfully.');
    }


    public function destroy(Designation $designation)
    {
        $designation->delete();

        return redirect()->route('designations.index')->with('success', 'Designation deleted successfully.');
    }

}

