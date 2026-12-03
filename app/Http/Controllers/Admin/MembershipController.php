<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Family;
use App\Models\Membership;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MembershipController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $today = Carbon::now();

        $families = Family::with(['memberships' => function ($q) {
            $q->latest('end_date');
        }])
        ->when($status, function ($query) use ($status, $today) {
            if ($status === 'active') {
                $query->whereHas('memberships', function ($q) use ($today) {
                    $q->where('start_date', '<=', $today)
                      ->where('end_date', '>=', $today);
                });
            } elseif ($status === 'inactive') {
                $query->whereDoesntHave('memberships', function ($q) use ($today) {
                    $q->where('start_date', '<=', $today)
                      ->where('end_date', '>=', $today);
                });
            }
        })
        ->paginate(10);

        return view('admin.memberships.index', compact('families', 'status'));
    }
}
