<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CountAdjustment;
use App\Models\Devotee;
use Illuminate\Http\Request;

class CountAdjustmentController extends Controller
{
    public function index()
    {
        $adjustment = CountAdjustment::current();
        $realCounts = self::realCounts();

        return view('admin.count-adjustments.index', compact('adjustment', 'realCounts'));
    }

    public function update(Request $request)
    {
        $rules = [];
        foreach (array_keys(CountAdjustment::COUNTERS) as $counter) {
            $rules[$counter] = 'required|integer|min:-1000000|max:1000000';
        }
        $validated = $request->validate($rules);

        $adjustment = CountAdjustment::first();

        if ($adjustment) {
            $adjustment->update($validated);
        } else {
            CountAdjustment::create($validated);
        }

        return redirect()->route('count-adjustments.index')->with('success', 'Website counts saved successfully.');
    }

    // Real registration counts, keyed like CountAdjustment::COUNTERS
    public static function realCounts()
    {
        return [
            'coordinators'  => Devotee::where('is_coordinator_willing', 2)->count(),
            'ground'        => Devotee::where('attending_for', 'Koti Namarchana')->where('slot_location', 'Ground')->count(),
            'gallery'       => Devotee::where('attending_for', 'Koti Namarchana')->where('slot_location', 'Gallery')->count(),
            'kumkumarchana' => Devotee::where('attending_for', 'Soundarya Lahari Parayanam')->count(),
        ];
    }
}
