<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Family;
use App\Models\Member;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ProfileController extends Controller
{
    public function toggleDonate(Request $request)
    {
        $request->validate([
            'type' => 'required|in:family,member',
            'id'   => 'required|integer',
        ]);

        if ($request->type === 'family') {
            $model = Family::findOrFail($request->id);
        } else {
            $model = Member::findOrFail($request->id);
        }

        $model->donate = $model->donate ? 0 : 1;
        $model->save();

        return response()->json([
            'status'  => 'success',
            'type'    => $request->type,
            'id'      => $model->id,
            'donate'  => $model->donate,
            'message' => ucfirst($request->type) . ' donate status updated successfully.',
        ]);
    }

    public function toggleFreelance(Request $request)
    {
        $request->validate([
            'type' => 'required|in:family,member',
            'id'   => 'required|integer',
        ]);

        if ($request->type === 'family') {
            $model = Family::findOrFail($request->id);
        } else {
            $model = Member::findOrFail($request->id);
        }

        $model->freelance_preference = $model->freelance_preference ? 0 : 1;
        $model->save();

        return response()->json([
            'status'  => 'success',
            'type'    => $request->type,
            'id'      => $model->id,
            'freelance_preference'  => $model->freelance_preference,
            'message' => ucfirst($request->type) . ' freelance preference status updated successfully.',
        ]);
    }

    public function toggleMobile(Request $request)
    {
        $request->validate([
            'type' => 'required|in:family,member',
            'id'   => 'required|integer',
        ]);

        if ($request->type === 'family') {
            $model = Family::findOrFail($request->id);
        } else {
            $model = Member::findOrFail($request->id);
        }

        $model->mobile_show = $model->mobile_show ? 0 : 1;
        $model->save();

        return response()->json([
            'status'  => 'success',
            'type'    => $request->type,
            'id'      => $model->id,
            'mobile_show'  => $model->mobile_show,
            'message' => ucfirst($request->type) . ' mobile show preference updated successfully.',
        ]);
    }

    public function toggleAge(Request $request)
    {
        $request->validate([
            'type' => 'required|in:family,member',
            'id'   => 'required|integer',
        ]);

        if ($request->type === 'family') {
            $model = Family::findOrFail($request->id);
        } else {
            $model = Member::findOrFail($request->id);
        }

        $model->age_show = $model->age_show ? 0 : 1;
        $model->save();

        return response()->json([
            'status'  => 'success',
            'type'    => $request->type,
            'id'      => $model->id,
            'age_show'  => $model->age_show,
            'message' => ucfirst($request->type) . ' age show preference updated successfully.',
        ]);
    }

    public function toggleJob(Request $request)
    {
        $request->validate([
            'type' => 'required|in:family,member',
            'id'   => 'required|integer',
        ]);

        if ($request->type === 'family') {
            $model = Family::findOrFail($request->id);
        } else {
            $model = Member::findOrFail($request->id);
        }

        $model->job_show = $model->job_show ? 0 : 1;
        $model->save();

        return response()->json([
            'status'  => 'success',
            'type'    => $request->type,
            'id'      => $model->id,
            'job_show'  => $model->job_show,
            'message' => ucfirst($request->type) . ' job show preference updated successfully.',
        ]);
    }

    public function toggleImage(Request $request)
    {
        $request->validate([
            'id'   => 'required|integer',
        ]);

        $model = Family::findOrFail($request->id);

        $model->image_show = $model->image_show ? 0 : 1;
        $model->save();

        return response()->json([
            'status'  => 'success',
            'id'      => $model->id,
            'image_show'  => $model->image_show,
            'message' => 'Image show preference updated successfully.',
        ]);
    }

    public function toggleAddress(Request $request)
    {
        $request->validate([
            'id'   => 'required|integer',
        ]);

        $model = Family::findOrFail($request->id);

        $model->address_show = $model->address_show ? 0 : 1;
        $model->save();

        return response()->json([
            'status'  => 'success',
            'id'      => $model->id,
            'address_show'  => $model->address_show,
            'message' => 'Address show preference updated successfully.',
        ]);
    }

}
