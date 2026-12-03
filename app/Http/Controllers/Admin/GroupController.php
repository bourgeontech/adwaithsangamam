<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Devotee;
use App\Models\Mandal;
use App\Models\DevoteeAddress;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    /**
     * List all mandal groups (opened by first registration)
     */
   public function index(Request $request)
{
    $query = Mandal::with('district')
        ->whereHas('devoteeAddresses.devotee')
        ->withCount([
            'devoteeAddresses as member_count' => function ($q) {
                $q->whereHas('devotee', function ($d) {
                    $d->where('attending_for', 'Koti Namarchana');
                });
            }
        ]);

    if ($request->filled('keyword')) {
        $keyword = $request->keyword;
        $query->where(function ($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%")
              ->orWhereHas('district', function ($d) use ($keyword) {
                  $d->where('name', 'like', "%{$keyword}%");
              });
        });
    }

    $groups = $query->orderBy('name')->paginate(15);
    return view('admin.groups.index', compact('groups'));
}
    /**
     * View all members of a mandal group
     */
//     public function show(Request $request, $mandalId)
//     {
//         $mandal = Mandal::with('district')->findOrFail($mandalId);

//         // Find coordinator of this mandal (approved = 2)
//         $coordinator = Devotee::where('is_coordinator_willing', 2)
//             ->whereHas('address', function ($q) use ($mandalId) {
//                 $q->where('mandal_id', $mandalId);
//             })
//             ->first();

//     $membersQuery = Devotee::with([
//         'devoteeType',
//         'address.mandal',
//         'address.district'
//     ])
//     ->where('attending_for', 'Koti Namarchana')
//     ->whereHas('address', function ($q) use ($mandalId) {
//         $q->where('mandal_id', $mandalId);
//     });
//         if ($request->filled('keyword')) {
//             $keyword = $request->keyword;
//             $membersQuery->where(function ($q) use ($keyword) {
//                 $q->where('name', 'like', "%{$keyword}%")
//                   ->orWhere('mobile', 'like', "%{$keyword}%")
//                   ->orWhere('unique_number', 'like', "%{$keyword}%");
//             });
//         }

//         $members     = $membersQuery->paginate(20);
//      $memberCount = Devotee::where('attending_for', 'Koti Namarchana')
//     ->whereHas('address', function ($q) use ($mandalId) {
//         $q->where('mandal_id', $mandalId);
//     })
//     ->count();
//         $remaining = 115 - $memberCount;

//         return view('admin.groups.show', compact(
//             'mandal', 'coordinator', 'members', 'memberCount', 'remaining'
//         ));
//     }








public function show(Request $request, $mandalId)
{
    $mandal = Mandal::with('district')->findOrFail($mandalId);

    // Find coordinator of this mandal (approved = 2)
    $coordinator = Devotee::where('is_coordinator_willing', 2)
        ->whereHas('address', function ($q) use ($mandalId) {
            $q->where('mandal_id', $mandalId);
        })
        ->first();

    $membersQuery = Devotee::with([
        'devoteeType',
        'address.mandal',
        'address.district'
    ])
    ->where('attending_for', 'Koti Namarchana')
    ->whereHas('address', function ($q) use ($mandalId) {
        $q->where('mandal_id', $mandalId);
    });

    if ($request->filled('keyword')) {
        $keyword = $request->keyword;
        $membersQuery->where(function ($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%")
              ->orWhere('mobile', 'like', "%{$keyword}%")
              ->orWhere('unique_number', 'like', "%{$keyword}%");
        });
    }

    $members = $membersQuery->paginate(20);

    $memberCount = Devotee::where('attending_for', 'Koti Namarchana')
        ->whereHas('address', function ($q) use ($mandalId) {
            $q->where('mandal_id', $mandalId);
        })
        ->count();

    $remaining = 150 - $memberCount;   // was 115

    return view('admin.groups.show', compact(
        'mandal', 'coordinator', 'members', 'memberCount', 'remaining'
    ));
}
}