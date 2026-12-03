<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Designation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DesignationController extends Controller
{

    public function designations(Request $request)
    {
        $designations = Designation::all()->map(function ($designation) {
            if ($designation->type === 'family') {
                $member = \DB::table('families')
                    ->select('id', 'family_name as name', 'residence_number', 'family_phone as mobile','image')
                    ->where('id', $designation->member_id)
                    ->first();
            } else {
                $member = \DB::table('members')
                    ->join('families', 'members.family_id', '=', 'families.id')
                    ->select(
                        'members.id',
                        'members.name',
                        'members.phone',
                        'families.residence_number'
                    )
                    ->where('members.id', $designation->member_id)
                    ->first();
            }

            return [
                'id'         => $designation->id,
                'name'       => $designation->name,
                'member_id'  => $designation->member_id,
                'type'       => $designation->type,
                'created_at' => $designation->created_at,
                'updated_at' => $designation->updated_at,
                'member'     => $member,
            ];
        });

        return response()->json([
            'status'       => 'success',
            'designations' => $designations,
        ]);
    }

    public function assignDesignation(Request $request)
    {
        $request->validate([
            'designation_id' => 'required|integer|exists:designations,id',
            'type'           => 'required|in:family,member',
            'member_id'      => 'required|integer',
        ]);

        $designation = Designation::find($request->designation_id);

        if (!$designation) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Designation not found',
            ], 404);
        }

        $designation->member_id = $request->member_id;
        $designation->type      = $request->type;
        $designation->save();

        return response()->json([
            'status'      => 'success',
            'message'     => 'Designation updated successfully',
            'designation' => $designation
        ]);
    }

    public function allMembersForDesignation(Request $request)
    {
        $search = $request->input('search');

        $familiesQuery = \DB::table('families')
            ->select('id', 'family_name', 'residence_number', 'family_phone');

        if ($search) {
            $familiesQuery->where(function ($q) use ($search) {
                $q->where('family_name', 'like', "%$search%")
                ->orWhere('family_phone', 'like', "%$search%")
                ->orWhere('residence_number', 'like', "%$search%");
            });
        }

        $families = $familiesQuery->get()->map(function ($family) {
            return [
                'id'           => $family->id,
                'name'         => $family->family_name,
                'residence_no' => $family->residence_number,
                'mobile'       => $family->family_phone,
                'type'         => 'family',
            ];
        });

        $membersQuery = \DB::table('members')
            ->join('families', 'members.family_id', '=', 'families.id')
            ->select(
                'members.id as member_id',
                'members.name as member_name',
                'members.phone as member_mobile',
                'families.residence_number',
                'families.family_phone'
            );

        if ($search) {
            $membersQuery->where(function ($q) use ($search) {
                $q->where('members.name', 'like', "%$search%")
                ->orWhere('members.phone', 'like', "%$search%")
                ->orWhere('families.residence_number', 'like', "%$search%");
            });
        }

        $members = $membersQuery->get()->map(function ($member) {
            return [
                'id'           => $member->member_id,
                'name'         => $member->member_name,
                'residence_no' => $member->residence_number,
                'mobile'       => $member->member_mobile ?? $member->family_phone,
                'type'         => 'member',
            ];
        });

        $all = $families->merge($members)->values();

        return response()->json([
            'status' => 'success',
            'data'   => $all,
        ]);
    }


}
