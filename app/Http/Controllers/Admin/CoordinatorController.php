<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Devotee;
use Illuminate\Http\Request;

class CoordinatorController extends Controller
{
   

// public function index(Request $request)
// {
//     // List 1 — Pending Approval (willing = 1)
//     $pendingQuery = Devotee::with([
//         'devoteeType',
//         'address.district',
//         'address.mandal'
//     ])->where('is_coordinator_willing', 1);

//     if ($request->filled('pending_keyword')) {
//         $keyword = $request->pending_keyword;
//         $pendingQuery->where(function ($q) use ($keyword) {
//             $q->where('name', 'like', "%{$keyword}%")
//               ->orWhere('mobile', 'like', "%{$keyword}%")
//               ->orWhere('unique_number', 'like', "%{$keyword}%");
//         });
//     }
//     $pendingList = $pendingQuery->orderByDesc('id')->paginate(10, ['*'], 'pending_page');

//     // List 2 — Approved Coordinators (willing = 2)
//     $approvedQuery = Devotee::with([
//         'devoteeType',
//         'address.district',
//         'address.mandal'
//     ])->where('is_coordinator_willing', 2);

//     if ($request->filled('approved_keyword')) {
//         $keyword = $request->approved_keyword;
//         $approvedQuery->where(function ($q) use ($keyword) {
//             $q->where('name', 'like', "%{$keyword}%")
//               ->orWhere('mobile', 'like', "%{$keyword}%")
//               ->orWhere('unique_number', 'like', "%{$keyword}%");
//         });
//     }
//     $approvedList = $approvedQuery->orderByDesc('id')->paginate(10, ['*'], 'approved_page');

//     $pendingCount  = Devotee::where('is_coordinator_willing', 1)->count();
//     $approvedCount = Devotee::where('is_coordinator_willing', 2)->count();

//     // Max display_order already saved in DB
//     $maxDisplayOrder = Devotee::where('is_coordinator_willing', 2)
//         ->where('is_display', true)
//         ->max('display_order') ?? 0;

//     return view('admin.coordinators.index', compact(
//         'pendingList', 'approvedList', 'pendingCount', 'approvedCount',
//         'maxDisplayOrder'
//     ));
// }





public function index(Request $request)
{
    // List 1 — Pending Approval (willing = 1)
    $pendingQuery = Devotee::with([
        'devoteeType',
        'address.district',
        'address.mandal'
    ])->where('is_coordinator_willing', 1);

    if ($request->filled('pending_keyword')) {
        $keyword = $request->pending_keyword;
        $pendingQuery->where(function ($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%")
              ->orWhere('mobile', 'like', "%{$keyword}%")
              ->orWhere('unique_number', 'like', "%{$keyword}%");
        });
    }
    $pendingList = $pendingQuery->orderByDesc('id')->paginate(10, ['*'], 'pending_page');

    // List 2 — Approved Coordinators (willing = 2)
    $approvedQuery = Devotee::with([
        'devoteeType',
        'address.district',
        'address.mandal'
    ])->where('is_coordinator_willing', 2);

    if ($request->filled('approved_keyword')) {
        $keyword = $request->approved_keyword;
        $approvedQuery->where(function ($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%")
              ->orWhere('mobile', 'like', "%{$keyword}%")
              ->orWhere('unique_number', 'like', "%{$keyword}%");
        });
    }
    $approvedList = $approvedQuery->orderByDesc('id')->paginate(10, ['*'], 'approved_page');

    $pendingCount  = Devotee::where('is_coordinator_willing', 1)->count();
    $approvedCount = Devotee::where('is_coordinator_willing', 2)->count();

    // // Max display_order already saved in DB
    // $maxDisplayOrder = Devotee::where('is_coordinator_willing', 2)
    //     ->where('is_display', true)
    //     ->max('display_order') ?? 0;

    return view('admin.coordinators.index', compact(
        'pendingList', 'approvedList', 'pendingCount', 'approvedCount'
        
    ));
}

// public function saveDisplay(Request $request)
// {
//     $ids     = $request->input('ordered_ids', []);
//     $startFrom = (int) $request->input('start_from', 0);
//     $pageIds = $request->input('page_ids', []);

//     // Only reset current page IDs — don't touch other pages
//     if (!empty($pageIds)) {
//         Devotee::whereIn('id', $pageIds)->update([
//             'is_display'    => false,
//             'display_order' => null,
//         ]);
//     }

//     // Save newly ticked ones continuing from last saved order
//     foreach ($ids as $position => $id) {
//         Devotee::where('id', $id)->update([
//             'is_display'    => true,
//             'display_order' => $startFrom + $position + 1,
//         ]);
//     }

//     return back()->with('success', count($ids) . ' coordinators marked for public display.');
// }

public function approve($id)
{
    $devotee = Devotee::findOrFail($id);

    $devotee->update([
        'is_coordinator_willing' => 2,
        'time_slot'              => 'both',
        'slot_location'          => 'Ground',
    ]);

    $mandalId      = $devotee->address->mandal_id ?? null;
    $assignedCount = 0;

    if ($mandalId) {
        $unassigned = Devotee::whereNull('coordinator_id')
            ->whereHas('address', function ($q) use ($mandalId) {
                $q->where('mandal_id', $mandalId);
            })
            ->where('id', '!=', $devotee->id)
            ->take(114)
            ->get();

        foreach ($unassigned as $member) {
            $member->update(['coordinator_id' => $devotee->id]);
            $assignedCount++;
        }
    }

    return redirect()->route('admin.coordinators.index')
        ->with('success',
            $devotee->name . ' approved as Coordinator. ' .
            $assignedCount . ' existing members assigned to their group.'
        );
}
 public function revoke($id)
{
    $devotee = Devotee::with('address')->findOrFail($id);

    // ✅ Clear all members assigned to this coordinator
    Devotee::where('coordinator_id', $devotee->id)
        ->update(['coordinator_id' => null]);

    // ✅ Bug fix: was ['is_coordinator_willing', 1] — correct syntax
    $devotee->update(['is_coordinator_willing' => 1]);

    return redirect()->route('admin.coordinators.index')
        ->with('success', $devotee->name . ' coordinator status revoked and all mandal members unassigned.');
}























}