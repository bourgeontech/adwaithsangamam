<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brochure;
use Illuminate\Http\Request;

class BrochureController extends Controller
{
    public function index(Request $request)
    {
        $query = Brochure::query();

        if ($request->has('keyword') && !empty($request->keyword)) {
            $query->where('title', 'LIKE', "%{$request->keyword}%");
        }

        $brochures = $query->orderBy('sort_order')->latest()->paginate(10);

        return view('admin.brochures.index', compact('brochures'));
    }

    public function create()
    {
        return view('admin.brochures.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'content'    => 'nullable|string',
            'image'      => 'required|image|mimes:jpeg,jpg,png,webp|max:5048',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        Brochure::create([
            'title'      => $validated['title'],
            'content'    => $validated['content'] ?? null,
            'image'      => $this->uploadImage($request),
            'is_active'  => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('brochures.index')->with('success', 'Update created successfully!');
    }

    public function edit($id)
    {
        $brochure = Brochure::findOrFail($id);
        return view('admin.brochures.edit', compact('brochure'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'content'    => 'nullable|string',
            'image'      => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5048',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $brochure = Brochure::findOrFail($id);

        $brochure->title      = $validated['title'];
        $brochure->content    = $validated['content'] ?? null;
        $brochure->is_active  = $request->boolean('is_active');
        $brochure->sort_order = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $this->deleteImage($brochure->image);
            $brochure->image = $this->uploadImage($request);
        }

        $brochure->save();

        return redirect()->route('brochures.index')->with('success', 'Update saved successfully.');
    }

    public function destroy(Brochure $brochure)
    {
        $this->deleteImage($brochure->image);
        $brochure->delete();

        return redirect()->route('brochures.index')->with('success', 'Update deleted successfully.');
    }

    private function uploadImage(Request $request)
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $name = time() . '_' . uniqid() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/brochures'), $name);

        return 'uploads/brochures/' . $name;
    }

    private function deleteImage($path)
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
