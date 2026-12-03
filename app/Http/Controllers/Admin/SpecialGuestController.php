<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuestGroup;
use App\Models\SpecialGuest;
use Illuminate\Http\Request;

class SpecialGuestController extends Controller
{
    public function index(Request $request)
    {
        $query = SpecialGuest::with('group');

        if ($request->filled('group')) {
            $request->group === 'none'
                ? $query->whereNull('guest_group_id')
                : $query->where('guest_group_id', $request->group);
        }

        if ($request->has('keyword') && !empty($request->keyword)) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->keyword}%")
                  ->orWhere('designation', 'LIKE', "%{$request->keyword}%");
            });
        }

        $guests = $query->ordered()->paginate(20)->withQueryString();
        $groups = GuestGroup::ordered()->get();

        return view('admin.special-guests.index', compact('guests', 'groups'));
    }

    public function create()
    {
        return view('admin.special-guests.form', ['guest' => null, 'groups' => GuestGroup::ordered()->get()]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateGuest($request, true);

        SpecialGuest::create([
            'guest_group_id' => $validated['guest_group_id'] ?? null,
            'name'        => $validated['name'],
            'designation' => $validated['designation'] ?? null,
            'about'       => $validated['about'] ?? null,
            'visit_date'  => $validated['visit_date'] ?? null,
            'photo'       => $this->uploadPhoto($request),
            'is_active'   => $request->boolean('is_active'),
            'sort_order'  => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('special-guests.index')->with('success', 'Special guest added successfully!');
    }

    public function edit(SpecialGuest $guest)
    {
        $groups = GuestGroup::ordered()->get();

        return view('admin.special-guests.form', compact('guest', 'groups'));
    }

    public function update(Request $request, SpecialGuest $guest)
    {
        $validated = $this->validateGuest($request, false);

        $guest->guest_group_id = $validated['guest_group_id'] ?? null;
        $guest->name        = $validated['name'];
        $guest->designation = $validated['designation'] ?? null;
        $guest->about       = $validated['about'] ?? null;
        $guest->visit_date  = $validated['visit_date'] ?? null;
        $guest->is_active   = $request->boolean('is_active');
        $guest->sort_order  = $validated['sort_order'] ?? 0;

        if ($request->hasFile('photo')) {
            $this->deletePhoto($guest->photo);
            $guest->photo = $this->uploadPhoto($request);
        }

        $guest->save();

        return redirect()->route('special-guests.index')->with('success', 'Special guest saved successfully.');
    }

    public function destroy(SpecialGuest $guest)
    {
        $this->deletePhoto($guest->photo);
        $guest->delete();

        return redirect()->route('special-guests.index')->with('success', 'Special guest deleted successfully.');
    }

    private function validateGuest(Request $request, $photoRequired)
    {
        return $request->validate([
            'guest_group_id' => 'nullable|exists:guest_groups,id',
            'name'        => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'about'       => 'nullable|string',
            'visit_date'  => 'nullable|date',
            'photo'       => ($photoRequired ? 'required' : 'nullable') . '|image|mimes:jpeg,jpg,png,webp|max:5048',
            'sort_order'  => 'nullable|integer|min:0',
        ]);
    }

    private function uploadPhoto(Request $request)
    {
        if (!$request->hasFile('photo')) {
            return null;
        }

        $name = time() . '_' . uniqid() . '.' . $request->photo->extension();
        $request->photo->move(public_path('uploads/special-guests'), $name);

        return 'uploads/special-guests/' . $name;
    }

    private function deletePhoto($path)
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
