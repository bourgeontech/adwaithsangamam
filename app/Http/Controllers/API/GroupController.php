<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Group;
use Illuminate\Http\Request;
use Carbon\Carbon;

class GroupController extends Controller
{
    public function groups(Request $request)
    {
        $groups = Group::all();

        return response()->json([
            'status' => 'success',
            'groups' => $groups,
        ]);
    }

    public function groupMembers(Request $request, $groupId)
    {
        $group = Group::find($groupId);

        if (!$group) {
            return response()->json([
                'status' => 'error',
                'message' => 'Group not found',
            ], 404);
        }

        $groupMembers = \DB::table('group_members')
            ->where('group_id', $groupId)
            ->get();

        $families = [];
        $members = [];

        foreach ($groupMembers as $gm) {
            if ($gm->type === 'family') {
                $family = \DB::table('families')->where('id', $gm->member_id)->first();
                if ($family) {
                    $families[] = $family;
                }
            } elseif ($gm->type === 'member') {
                $member = \DB::table('members')->where('id', $gm->member_id)->first();
                if ($member) {
                    $members[] = $member;
                }
            }
        }

        return response()->json([
            'status'   => 'success',
            'group'    => $group,
            'families' => $families,
            'members'  => $members,
        ]);
    }

    public function allMembersWithGroupStatus(Request $request, $groupId)
    {
        $group = Group::find($groupId);

        if (!$group) {
            return response()->json([
                'status' => 'error',
                'message' => 'Group not found',
            ], 404);
        }

        $search = $request->input('search');

        $groupMembers = \DB::table('group_members')
            ->where('group_id', $groupId)
            ->get()
            ->map(function ($gm) {
                return [
                    'id'   => $gm->member_id,
                    'type' => $gm->type
                ];
            })
            ->toArray();

        $groupMemberLookup = collect($groupMembers)->groupBy('type');

        $familiesQuery = \DB::table('families')
            ->select('id', 'family_name', 'residence_number', 'family_phone');

        if ($search) {
            $familiesQuery->where(function ($q) use ($search) {
                $q->where('family_name', 'like', "%$search%")
                ->orWhere('family_phone', 'like', "%$search%")
                ->orWhere('residence_number', 'like', "%$search%");
            });
        }

        $families = $familiesQuery->get()->map(function ($family) use ($groupMemberLookup) {
            $isMember = $groupMemberLookup->has('family') &&
                collect($groupMemberLookup['family'])->contains('id', $family->id);

            return [
                'id'           => $family->id,
                'name'         => $family->family_name,
                'residence_no' => $family->residence_number,
                'mobile'       => $family->family_phone,
                'type'         => 'family',
                'is_member'    => $isMember ? 1 : 0,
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

        $members = $membersQuery->get()->map(function ($member) use ($groupMemberLookup) {
            $isMember = $groupMemberLookup->has('member') &&
                collect($groupMemberLookup['member'])->contains('id', $member->member_id);

            return [
                'id'           => $member->member_id,
                'name'         => $member->member_name,
                'residence_no' => $member->residence_number,
                'mobile'       => $member->member_mobile ?? $member->family_phone,
                'type'         => 'member',
                'is_member'    => $isMember ? 1 : 0,
            ];
        });

        $all = $families->merge($members)->values();

        return response()->json([
            'status' => 'success',
            'group'  => $group,
            'data'   => $all,
        ]);
    }

    public function toggleGroupMember(Request $request)
    {
        $request->validate([
            'type'     => 'required|in:family,member',
            'id'       => 'required|integer',
            'group_id' => 'required|integer',
        ]);

        $type     = $request->type;
        $memberId = $request->id;
        $groupId  = $request->group_id;

        $exists = \DB::table('group_members')
            ->where('group_id', $groupId)
            ->where('member_id', $memberId)
            ->where('type', $type)
            ->first();

        if ($exists) {
            \DB::table('group_members')
                ->where('group_id', $groupId)
                ->where('member_id', $memberId)
                ->where('type', $type)
                ->delete();

            return response()->json([
                'status'  => 'success',
                'action'  => 'removed',
                'message' => ucfirst($type) . " removed from group successfully"
            ]);
        } else {
            \DB::table('group_members')->insert([
                'group_id'   => $groupId,
                'member_id'  => $memberId,
                'type'       => $type,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'status'  => 'success',
                'action'  => 'added',
                'message' => ucfirst($type) . " added to group successfully"
            ]);
        }
    }

}
