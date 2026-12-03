<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Family;
use App\Models\Member;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SearchController extends Controller
{
    public function searchBySkill(Request $request)
    {
        $request->validate([
            'skill_id' => 'required|integer'
        ]);

        $skillId = (int) $request->input('skill_id');

        $families = Family::whereJsonContains('skills', $skillId)
            ->where('freelance_preference', 1)
            ->get([
                'id',
                'family_name as name',
                'family_phone as phone',
                'family_blood_group as blood_group',
                'family_age as age'
            ])
            ->map(function ($item) {
                $item->type = 'family';
                return $item;
            });

        $members = Member::whereJsonContains('skills', $skillId)
            ->where('freelance_preference', 1)
            ->get([
                'id',
                'name',
                'phone',
                'blood_group',
                'age'
            ])
            ->map(function ($item) {
                $item->type = 'member';
                return $item;
            });

        $results = $families->merge($members);

        return response()->json([
            'success' => true,
            'count' => $results->count(),
            'results' => $results
        ]);
    }

    public function search(Request $request)
    {
        $request->validate([
            'query' => 'required|string'
        ]);

        $search = $request->input('query');

        $families = Family::where(function ($q) use ($search) {
            $q->where('family_phone', 'like', '%' . $search . '%')
                ->orWhere('family_name', 'like', '%' . $search . '%')
                ->orWhere('address', 'like', '%' . $search . '%')
                ->orWhere('residence_number', 'like', '%' . $search . '%');
        })
            ->orderBy('family_name', 'asc')
            ->get(['id', 'family_name as name', 'family_phone as phone', 'family_blood_group as blood_group', 'family_age as age'])
            ->map(function ($item) {
                $item->type = 'family';
                return $item;
            });

        $members = Member::where(function ($q) use ($search) {
            $q->where('phone', 'like', '%' . $search . '%')
                ->orWhere('name', 'like', '%' . $search . '%');
        })
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'phone', 'blood_group', 'age'])
            ->map(function ($item) {
                $item->type = 'member';
                return $item;
            });

        $results = $families->merge($members)->sortBy('name')->values();

        return response()->json([
            'success' => true,
            'count' => $results->count(),
            'results' => $results
        ]);
    }

    public function searchByGroup(Request $request)
    {
        $request->validate([
            'blood_group' => 'required|string'
        ]);

        $group = $request->input('blood_group');

        $families = Family::where('family_blood_group', 'like', '%' . $group . '%')
            ->where('donate', 1)
            ->orderBy('family_name', 'asc') 
            ->get(['id', 'family_name as name', 'family_phone as phone', 'family_blood_group as blood_group', 'family_age as age'])
            ->map(function ($item) {
                $item->type = 'family';
                return $item;
            });

        $members = Member::where('blood_group', 'like', '%' . $group . '%')
            ->where('donate', 1)
            ->orderBy('name', 'asc') 
            ->get(['id', 'name', 'phone', 'blood_group', 'age'])
            ->map(function ($item) {
                $item->type = 'member';
                return $item;
            });

        $results = $families->merge($members)->sortBy('name')->values();

        return response()->json([
            'success' => true,
            'count' => $results->count(),
            'results' => $results
        ]);
    }

    public function showSearchDetails(Request $request)
    {
        $type = $request->input('type');
        $id = $request->input('id');

        if ($type === 'family') {
            $family = Family::with('members')->find($id);
            if (!$family) {
                return response()->json(['status' => 'error', 'message' => 'Family not found'], 404);
            }

            return response()->json([
                'status' => 'success',
                'family' => $family,
            ]);
        } elseif ($type === 'member') {
            $member = Member::find($id);
            if (!$member) {
                return response()->json(['status' => 'error', 'message' => 'Member not found'], 404);
            }

            $family = $member->family()->with('members')->first();

            if (!$family) {
                return response()->json(['status' => 'error', 'message' => 'Family not found for this member'], 404);
            }

            return response()->json([
                'status' => 'success',
                'family' => $family,
                'selected_member_id' => $member->id,
            ]);
        }

        return response()->json(['status' => 'error', 'message' => 'Invalid type'], 400);
    }


}
