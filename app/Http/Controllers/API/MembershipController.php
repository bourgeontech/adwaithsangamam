<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\Setting;
use App\Models\Membership;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class MembershipController extends Controller
{

    public function membershipAmount()
    {
        $setting = Setting::first();

        if (!$setting) {
            return response()->json([
                'success' => false,
                'message' => 'Membership amount not set.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'membership_amount' => $setting->membership_amount,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'family_id'      => 'required|exists:families,id',
            'amount'         => 'required|numeric|min:0',
            'payment_mode'   => 'required|string|max:50',
            'transaction_id' => 'nullable|string|max:100',
        ]);

        $receiptNo = 'RCP-' . strtoupper(Str::random(8));

        $startDate = Carbon::now()->startOfDay();
        $endDate   = $startDate->copy()->addYear()->subDay();

        $membership = Membership::create([
            'family_id'      => $validated['family_id'],
            'start_date'     => $startDate,
            'end_date'       => $endDate,
            'amount'         => $validated['amount'],
            'receipt_no'     => $receiptNo,
            'payment_mode'   => $validated['payment_mode'],
            'transaction_id' => $validated['transaction_id'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Membership activated successfully for one year. Receipt No: {$membership->receipt_no}",
            'data'    => $membership
        ]);
    }

    public function membershipsList(Request $request)
    {
        $family = $request->user();

        $current = $family->memberships()
                    ->where('end_date', '>=', now())
                    ->orderByDesc('end_date')
                    ->get();

        $past = $family->memberships()
                    ->where('end_date', '<', now())
                    ->orderByDesc('end_date')
                    ->get();

        return response()->json([
            'status' => 'success',
            'current_memberships' => $current,
            'past_memberships' => $past,
        ]);
    }


    public function downloadReceipt($id)
    {
        $membership = Membership::with('family')->findOrFail($id);

        if ($membership->family_id !== Auth::id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized access to receipt'
            ], 403);
        }

        $pdf = Pdf::loadView('pdf.membership_receipt', compact('membership'));

        return $pdf->download('membership-receipt-'.$membership->receipt_no.'.pdf');
    }
}
