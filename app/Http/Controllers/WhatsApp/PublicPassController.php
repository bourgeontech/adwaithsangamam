<?php

namespace App\Http\Controllers\WhatsApp;

use App\Http\Controllers\Controller;
use App\Models\Devotee;
use App\Models\DevoteeAddress;
use App\Models\DevoteeType;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Public, login-free pass page for devotees who registered through the
 * WhatsApp bot (/pass/{token}). Shows the pass and lets bot registrants fill
 * in the details the bot doesn't collect. Separate from the website flow.
 */
class PublicPassController extends Controller
{
    private function findByToken(string $token): Devotee
    {
        abort_unless(preg_match('/^[A-Za-z0-9]{32}$/', $token), 404);

        return Devotee::with(['address.district', 'address.mandal', 'devoteeType', 'coordinator'])
            ->where('pass_token', $token)
            ->where('status', 1)
            ->firstOrFail();
    }

    public function show(string $token)
    {
        $devotee   = $this->findByToken($token);
        $districts = $devotee->details_completed ? collect() : District::orderBy('name')->get();

        return response()
            ->view('whatsapp.public-pass', compact('devotee', 'districts', 'token'))
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function updateDetails(Request $request, string $token)
    {
        $devotee = $this->findByToken($token);

        if ($devotee->details_completed) {
            return redirect()->route('wa.pass.show', $token);
        }

        $isNamarchana = $devotee->attending_for === 'Koti Namarchana';
        $isKumkum     = $devotee->attending_for === 'Soundarya Lahari Parayanam';

        // Same rules as the website form for these programmes.
        $rules = [
            'age'         => 'required|integer|min:' . ($isNamarchana ? 12 : 1) . '|max:120',
            'district_id' => ($isKumkum ? 'nullable' : 'required') . '|exists:districts,id',
            'mandal_id'   => ($isKumkum ? 'nullable' : 'required') . '|exists:mandals,id',
            'house_name'  => 'nullable|string|max:255',
            'street_name' => 'nullable|string|max:255',
            'email'       => 'nullable|email|max:150',
        ];
        if ($isNamarchana) {
            $rules['gender']              = 'required|in:Male,Female,Other';
            $rules['no_times_sabarimala'] = 'required|integer|min:0|max:100';
        }
        if ($isKumkum) {
            $rules['registration_mode'] = 'required|in:Online,Offline';
        }

        $data = $request->validate($rules);

        // Same per-mandal cap the website enforces for Koti Namarchana.
        if ($isNamarchana) {
            $mandalCount = Devotee::where('attending_for', 'Koti Namarchana')
                ->where('time_slot', '10:00-12:00 pm')
                ->where('id', '!=', $devotee->id)
                ->whereHas('address', fn ($q) => $q->where('mandal_id', $data['mandal_id']))
                ->count();

            if ($mandalCount >= 150) {
                return back()
                    ->withErrors(['mandal_id' => 'Registrations are full for your Mandal (150/150). Please contact the helpline.'])
                    ->withInput();
            }
        }

        DB::transaction(function () use ($devotee, $data, $isNamarchana, $isKumkum) {
            $update = [
                'age'               => (int) $data['age'],
                'slot_location'     => ((int) $data['age'] >= 60) ? 'Gallery' : 'Ground',
                'details_completed' => 1,
            ];
            if (!empty($data['email'])) {
                $update['email'] = $data['email'];
            }
            if ($isNamarchana) {
                $times = (int) $data['no_times_sabarimala'];
                $type = DevoteeType::where('min_count', '<=', $times)
                    ->where(fn ($q) => $q->where('max_count', '>=', $times)->orWhereNull('max_count'))
                    ->first();

                $update['gender']              = $data['gender'];
                $update['no_times_sabarimala'] = $times;
                $update['devotee_type_id']     = $type->id ?? null;
                $update['time_slot']           = '10:00-12:00 pm';
            }
            if ($isKumkum) {
                $update['gender']            = 'Female';
                $update['registration_mode'] = $data['registration_mode'];
            }

            $devotee->update($update);

            DevoteeAddress::updateOrCreate(
                ['devotee_id' => $devotee->id],
                [
                    'state'       => 'Telangana',
                    'district_id' => $data['district_id'] ?? null,
                    'mandal_id'   => $data['mandal_id'] ?? null,
                    'house_name'  => $data['house_name'] ?? null,
                    'street_name' => $data['street_name'] ?? null,
                ]
            );

            // Same coordinator assignment as the website registration.
            if (!$devotee->coordinator_id && !empty($data['mandal_id'])) {
                $coordinator = Devotee::where('is_coordinator_willing', 2)
                    ->whereHas('address', fn ($q) => $q->where('mandal_id', $data['mandal_id']))
                    ->first();

                if ($coordinator && Devotee::where('coordinator_id', $coordinator->id)->count() < 150) {
                    $devotee->update(['coordinator_id' => $coordinator->id]);
                }
            }
        });

        return redirect()->route('wa.pass.show', $token)->with('success', 'Thank you! Your details have been saved.');
    }
}
