<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sponsor;
use Illuminate\Http\Request;

class SponsorController extends Controller
{
    public function index(Request $request)
    {
        $query = Sponsor::query();

        if ($request->has('keyword') && !empty($request->keyword)) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->keyword}%")
                  ->orWhere('category', 'LIKE', "%{$request->keyword}%");
            });
        }

        $sponsors = $query->ordered()->paginate(20);

        return view('admin.sponsors.index', compact('sponsors'));
    }

    public function create()
    {
        return view('admin.sponsors.form', ['sponsor' => null, 'categories' => $this->categories()]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateSponsor($request, true);

        Sponsor::create([
            'name'       => $validated['name'],
            'type'       => $validated['type'],
            'category'   => $validated['category'] ?? null,
            'website'    => $validated['website'] ?? null,
            'logo'       => $this->uploadLogo($request),
            'is_active'  => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('sponsors.index')->with('success', 'Sponsor added successfully!');
    }

    public function edit(Sponsor $sponsor)
    {
        return view('admin.sponsors.form', ['sponsor' => $sponsor, 'categories' => $this->categories()]);
    }

    public function update(Request $request, Sponsor $sponsor)
    {
        $validated = $this->validateSponsor($request, false);

        $sponsor->name       = $validated['name'];
        $sponsor->type       = $validated['type'];
        $sponsor->category   = $validated['category'] ?? null;
        $sponsor->website    = $validated['website'] ?? null;
        $sponsor->is_active  = $request->boolean('is_active');
        $sponsor->sort_order = $validated['sort_order'] ?? 0;

        if ($request->hasFile('logo')) {
            $this->deleteLogo($sponsor->logo);
            $sponsor->logo = $this->uploadLogo($request);
        }

        $sponsor->save();

        return redirect()->route('sponsors.index')->with('success', 'Sponsor saved successfully.');
    }

    public function destroy(Sponsor $sponsor)
    {
        $this->deleteLogo($sponsor->logo);
        $sponsor->delete();

        return redirect()->route('sponsors.index')->with('success', 'Sponsor deleted successfully.');
    }

    private function validateSponsor(Request $request, $logoRequired)
    {
        return $request->validate([
            'name'       => 'required|string|max:255',
            'type'       => 'required|in:' . implode(',', Sponsor::TYPES),
            'category'   => 'nullable|string|max:100',
            'website'    => 'nullable|url|max:255',
            'logo'       => ($logoRequired ? 'required' : 'nullable') . '|image|mimes:jpeg,jpg,png,webp|max:5048',
            'sort_order' => 'nullable|integer|min:0',
        ]);
    }

    // Categories already in use, offered as suggestions in the form
    private function categories()
    {
        return Sponsor::whereNotNull('category')->where('category', '!=', '')
            ->distinct()->orderBy('category')->pluck('category');
    }

    private function uploadLogo(Request $request)
    {
        if (!$request->hasFile('logo')) {
            return null;
        }

        $name = time() . '_' . uniqid() . '.' . $request->logo->extension();
        $request->logo->move(public_path('uploads/sponsors'), $name);

        return 'uploads/sponsors/' . $name;
    }

    private function deleteLogo($path)
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
