<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Committee;
use Illuminate\Http\Request;

class CommitteeController extends Controller
{
    public function index(Request $request)
    {
        $query = Committee::withCount('members');

        if ($request->has('keyword') && !empty($request->keyword)) {
            $query->where('name', 'LIKE', "%{$request->keyword}%");
        }

        $committees = $query->ordered()->paginate(20);

        return view('admin.committees.index', compact('committees'));
    }

    public function create()
    {
        return view('admin.committees.form', ['committee' => null]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateCommittee($request);

        Committee::create([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_core'     => $request->boolean('is_core'),
            'is_active'   => $request->boolean('is_active'),
            'sort_order'  => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('committees.index')->with('success', 'Committee created successfully!');
    }

    public function edit(Committee $committee)
    {
        return view('admin.committees.form', compact('committee'));
    }

    public function update(Request $request, Committee $committee)
    {
        $validated = $this->validateCommittee($request);

        $committee->update([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_core'     => $request->boolean('is_core'),
            'is_active'   => $request->boolean('is_active'),
            'sort_order'  => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('committees.index')->with('success', 'Committee saved successfully.');
    }

    public function destroy(Committee $committee)
    {
        foreach ($committee->members as $member) {
            if ($member->photo && file_exists(public_path($member->photo))) {
                @unlink(public_path($member->photo));
            }
        }

        $committee->members()->delete();
        $committee->delete();

        return redirect()->route('committees.index')->with('success', 'Committee and its members deleted.');
    }

    private function validateCommittee(Request $request)
    {
        return $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order'  => 'nullable|integer|min:0',
        ]);
    }
}
