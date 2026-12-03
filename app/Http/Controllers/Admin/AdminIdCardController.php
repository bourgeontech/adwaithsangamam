<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Devotee;
use Illuminate\Http\Request;

// Admin: look up a devotee by mobile number (or unique ID) and download
// their ID card directly, without the devotee OTP login.
class AdminIdCardController extends Controller
{
    protected $relations = ['address.district', 'address.mandal', 'devoteeType', 'coordinator'];

    // Search form + results (one match shows the card, several show a list)
    public function index(Request $request)
    {
        $number   = trim((string) $request->query('number', ''));
        $matches  = collect();
        $devotee  = null;

        if ($number !== '') {
            $request->validate(['number' => 'max:50']);

            $digits = preg_replace('/\D/', '', $number);
            // Accept "91XXXXXXXXXX" / "+91 ..." as well as plain 10-digit numbers
            if (strlen($digits) === 12 && substr($digits, 0, 2) === '91') {
                $digits = substr($digits, 2);
            }

            $matches = Devotee::with($this->relations)
                ->where(function ($q) use ($number, $digits) {
                    $q->where('unique_number', $number);
                    if ($digits !== '') {
                        $q->orWhere('mobile', $digits);
                    }
                })
                ->orderBy('id')
                ->get();

            if ($matches->count() === 1) {
                $devotee = $matches->first();
            }
        }

        return view('admin.idcards.index', compact('number', 'matches', 'devotee'));
    }

    // Show a specific devotee's card (used when one mobile has several devotees)
    public function show(Devotee $devotee)
    {
        $devotee->load($this->relations);
        $number  = $devotee->mobile;
        $matches = collect([$devotee]);

        return view('admin.idcards.index', compact('number', 'matches', 'devotee'));
    }
}
