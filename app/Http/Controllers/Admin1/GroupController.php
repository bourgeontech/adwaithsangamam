<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GroupController extends Controller
{
    public function index(Request $request)
    {
        $query = Group::query();
    
        if ($request->has('keyword') && !empty($request->keyword)) {
            $search = $request->keyword;
            $query->where('name', 'LIKE', "%{$search}%");
        }
    
        $groups = $query->latest()->paginate(10);
    
        return view('admin.groups.index', compact('groups'));
    }
    

    public function create()
    {
        return view('admin.groups.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Group::create([
            'name' => $validated['name'],
        ]);

        return redirect()->route('groups.index')->with('success', 'Group created successfully!');
    }

    public function edit($id)
    {
        $group = Group::findOrFail($id);
        return view('admin.groups.edit', compact('group'));
    }    

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $group = Group::findOrFail($id);

        $group->name = $request->name;

        $group->save();

        return redirect()->route('groups.index')->with('success', 'Group updated successfully.');
    }


    public function destroy(Group $group)
    {
        $group->delete();

        return redirect()->route('groups.index')->with('success', 'Group deleted successfully.');
    }

}

