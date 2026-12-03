<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Committee;
use App\Models\CommitteeMember;
use Illuminate\Http\Request;

class CommitteeMemberController extends Controller
{
    public function index(Request $request, Committee $committee)
    {
        $query = $committee->members();

        if ($request->has('keyword') && !empty($request->keyword)) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->keyword}%")
                  ->orWhere('designation', 'LIKE', "%{$request->keyword}%");
            });
        }

        $members = $query->paginate(25);

        return view('admin.committee-members.index', compact('committee', 'members'));
    }

    public function create(Committee $committee)
    {
        return view('admin.committee-members.form', ['committee' => $committee, 'member' => null]);
    }

    public function store(Request $request, Committee $committee)
    {
        $validated = $this->validateMember($request);

        $committee->members()->create([
            'name'        => $validated['name'],
            'designation' => $validated['designation'] ?? null,
            'place'       => $validated['place'] ?? null,
            'about'       => $validated['about'] ?? null,
            'photo'       => $this->uploadPhoto($request),
            'is_active'   => $request->boolean('is_active'),
            'sort_order'  => $validated['sort_order'] ?? 0,
        ]);

        $redirect = $request->has('save_and_new')
            ? redirect()->route('committees.members.create', $committee)
            : redirect()->route('committees.members.index', $committee);

        return $redirect->with('success', 'Member added successfully!');
    }

    public function edit(Committee $committee, CommitteeMember $member)
    {
        abort_unless($member->committee_id === $committee->id, 404);

        return view('admin.committee-members.form', compact('committee', 'member'));
    }

    public function update(Request $request, Committee $committee, CommitteeMember $member)
    {
        abort_unless($member->committee_id === $committee->id, 404);

        $validated = $this->validateMember($request);

        $member->name        = $validated['name'];
        $member->designation = $validated['designation'] ?? null;
        $member->place       = $validated['place'] ?? null;
        $member->about       = $validated['about'] ?? null;
        $member->is_active   = $request->boolean('is_active');
        $member->sort_order  = $validated['sort_order'] ?? 0;

        if ($request->hasFile('photo')) {
            $this->deletePhoto($member->photo);
            $member->photo = $this->uploadPhoto($request);
        } elseif ($request->boolean('remove_photo')) {
            $this->deletePhoto($member->photo);
            $member->photo = null;
        }

        $member->save();

        return redirect()->route('committees.members.index', $committee)->with('success', 'Member saved successfully.');
    }

    public function destroy(Committee $committee, CommitteeMember $member)
    {
        abort_unless($member->committee_id === $committee->id, 404);

        $this->deletePhoto($member->photo);
        $member->delete();

        return redirect()->route('committees.members.index', $committee)->with('success', 'Member deleted successfully.');
    }

    private function validateMember(Request $request)
    {
        return $request->validate([
            'name'        => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'place'       => 'nullable|string|max:255',
            'about'       => 'nullable|string',
            'photo'       => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5048',
            'sort_order'  => 'nullable|integer|min:0',
        ]);
    }

    private function uploadPhoto(Request $request)
    {
        if (!$request->hasFile('photo')) {
            return null;
        }

        $name = time() . '_' . uniqid() . '.' . $request->photo->extension();
        $request->photo->move(public_path('uploads/committees'), $name);

        return 'uploads/committees/' . $name;
    }

    private function deletePhoto($path)
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
