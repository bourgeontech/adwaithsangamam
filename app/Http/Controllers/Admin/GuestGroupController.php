<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuestGroup;
use Illuminate\Http\Request;

class GuestGroupController extends Controller
{
    public function index(Request $request)
    {
        $query = GuestGroup::withCount('guests');

        if ($request->has('keyword') && !empty($request->keyword)) {
            $query->where('name', 'LIKE', "%{$request->keyword}%");
        }

        $groups = $query->ordered()->paginate(20);

        return view('admin.guest-groups.index', compact('groups'));
    }

    public function create()
    {
        return view('admin.guest-groups.form', ['group' => null]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateGroup($request);

        GuestGroup::create([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active'   => $request->boolean('is_active'),
            'sort_order'  => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('guest-groups.index')->with('success', 'Guest group created successfully!');
    }

    public function edit(GuestGroup $group)
    {
        return view('admin.guest-groups.form', compact('group'));
    }

    public function update(Request $request, GuestGroup $group)
    {
        $validated = $this->validateGroup($request);

        $group->update([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active'   => $request->boolean('is_active'),
            'sort_order'  => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('guest-groups.index')->with('success', 'Guest group saved successfully.');
    }

    public function destroy(GuestGroup $group)
    {
        // The guests stay; they just move to "Other Guests" without a group
        $group->guests()->update(['guest_group_id' => null]);
        $group->delete();

        return redirect()->route('guest-groups.index')->with('success', 'Guest group deleted. Its guests are kept without a group.');
    }

    private function validateGroup(Request $request)
    {
        return $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order'  => 'nullable|integer|min:0',
        ]);
    }
}
