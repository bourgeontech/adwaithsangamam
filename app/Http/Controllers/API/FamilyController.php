<?php

namespace App\Http\Controllers\API;

use DB;
use App\Models\Skill;
use App\Models\Family;
use App\Models\Member;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class FamilyController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'family_phone' => 'required',
            'password' => 'required',
        ]);

        $family = Family::where('family_phone', $request->family_phone)->first();

        if (!$family || !Hash::check($request->password, $family->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid phone number or password',
            ], 401);
        }

        $token = $family->createToken('family-token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Login successful',
            'token' => $token,
            'family' => [
                'id' => $family->id,
                'name' => $family->family_name,
                'phone' => $family->family_phone,
                'image' => $family->image,
                'password_default' => $family->password_default,
                'is_admin' => $family->is_admin,
            ],
        ]);
    }

    public function profile(Request $request)
    {
        $family = $request->user();
        $membership = $family->memberships()->latest('end_date')->first();

        $status = 'inactive';
        if ($membership) {
            if ($membership->start_date <= now() && $membership->end_date >= now()) {
                $status = 'active';
            } elseif ($membership->end_date < now()) {
                $status = 'expired';
            } elseif ($membership->start_date > now()) {
                $status = 'pending';
            }
        }

        $allGroups = \App\Models\Group::pluck('name')->toArray();

        return response()->json([
            'status' => 'success',
            'family' => [
                'id' => $family->id,
                'name' => $family->family_name,
                'phone' => $family->family_phone,
                'address' => $family->address,
                'residence_number' => $family->residence_number,
                'ownership' => $family->ownership,
                'membership_status' => $status,
                'groups' => $allGroups, 
            ],
        ]);
    }

    public function showDetails(Request $request)
    {
        $family = $request->user()->load('members', 'memberships');
        $membership = $family->memberships()->latest('end_date')->first();

        $status = 'inactive';
        if ($membership) {
            if ($membership->start_date <= now() && $membership->end_date >= now()) {
                $status = 'active';
            } elseif ($membership->end_date < now()) {
                $status = 'expired';
            } elseif ($membership->start_date > now()) {
                $status = 'pending';
            }
        }

        return response()->json([
            'status' => 'success',
            'family' => $family,
            'membership_status' => $status,
        ]);
    }


    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $family = $request->user();

        if (!Hash::check($request->current_password, $family->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Current password is incorrect',
            ], 403);
        }

        if (Hash::check($request->new_password, $family->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'New password cannot be the same as the current password',
            ], 422);
        }

        $family->password = bcrypt($request->new_password);
        $family->password_default = 0;
        $family->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Password updated successfully',
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Logged out successfully',
        ]);
    }

    public function updateFamily(Request $request)
    {
        $family = $request->user();

        if (!$family) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'family_name' => 'required|string|max:255',
            'family_phone' => 'required|string|max:20',
            'family_age' => 'nullable|integer|min:0|max:120',
            'family_blood_group' => 'nullable|string|max:3',
            'address' => 'nullable|string|max:500',
            'job' => 'nullable|string|max:255',
            'ownership' => 'nullable|string|max:50',
            'residence_number' => 'nullable|string|max:50',
            'description' => 'nullable|string',

            'family_skills' => 'nullable|array',
            'family_skills.*' => 'integer',

            'members' => 'nullable|array',
            'members.*.id' => 'nullable|integer|exists:members,id',
            'members.*.name' => 'required|string|max:255',
            'members.*.relationship' => 'nullable|string|max:50',
            'members.*.phone' => 'nullable|string|max:20',
            'members.*.age' => 'nullable|integer|min:0|max:120',
            'members.*.job_education' => 'nullable|string|max:255',
            'members.*.blood_group' => 'nullable|string|max:3',
            'members.*.skills' => 'nullable|array',
            'members.*.skills.*' => 'integer',
        ]);

        $family->update([
            'family_name' => $validated['family_name'],
            'family_phone' => $validated['family_phone'],
            'family_age' => $validated['family_age'] ?? null,
            'family_blood_group' => $validated['family_blood_group'] ?? null,
            'address' => $validated['address'] ?? null,
            'job' => $validated['job'] ?? null,
            'ownership' => $validated['ownership'] ?? null,
            'residence_number' => $validated['residence_number'] ?? null,
            'description' => $validated['description'] ?? null,
            'skills' => $validated['family_skills'] ?? [],
        ]);

        $submittedMembers = collect($validated['members'] ?? []);
        $existingMembers = $family->members()->get()->keyBy('id');

        foreach ($submittedMembers as $memberData) {
            if (!empty($memberData['id']) && $existingMembers->has($memberData['id'])) {

                $existingMembers[$memberData['id']]->update([
                    'name' => $memberData['name'],
                    'relationship' => $memberData['relationship'] ?? null,
                    'phone' => $memberData['phone'] ?? null,
                    'age' => $memberData['age'] ?? null,
                    'job_education' => $memberData['job_education'] ?? null,
                    'blood_group' => $memberData['blood_group'] ?? null,
                    'skills' => $memberData['skills'] ?? [],
                ]);
                $existingMembers->forget($memberData['id']);
            } else {
                $family->members()->create([
                    'name' => $memberData['name'],
                    'relationship' => $memberData['relationship'] ?? null,
                    'phone' => $memberData['phone'] ?? null,
                    'age' => $memberData['age'] ?? null,
                    'job_education' => $memberData['job_education'] ?? null,
                    'blood_group' => $memberData['blood_group'] ?? null,
                    'skills' => $memberData['skills'] ?? [],
                ]);
            }
        }

        foreach ($existingMembers as $member) {
            $member->delete();
        }

        return response()->json([
            'message' => 'Family updated successfully',
            'family' => $family->fresh('members'),
            'status' => 'success',
        ]);
    }


    public function register(Request $request)
    {
        $validated = $request->validate([
            'family_name' => 'required|string|max:255',
            'family_phone' => 'required|string|max:20',
            'family_age' => 'nullable|integer|min:0|max:120',
            'family_blood_group' => 'nullable|string|max:3',
            'address' => 'nullable|string|max:500',
            'job' => 'nullable|string|max:255',
            'ownership' => 'nullable|string|max:50',
            'residence_number' => 'nullable|string|max:50',
            'description' => 'nullable|string',

            'family_skills' => 'nullable|array',
            'family_skills.*' => 'integer',

            'members' => 'nullable|array',
            'members.*.name' => 'required|string|max:255',
            'members.*.relationship' => 'nullable|string|max:50',
            'members.*.phone' => 'nullable|string|max:20',
            'members.*.age' => 'nullable|integer|min:0|max:120',
            'members.*.job_education' => 'nullable|string|max:255',
            'members.*.blood_group' => 'nullable|string|max:3',

            'members.*.skills' => 'nullable|array',
            'members.*.skills.*' => 'integer',
        ]);

        $family = Family::create([
            'family_name' => $validated['family_name'],
            'family_phone' => $validated['family_phone'],
            'family_age' => $validated['family_age'] ?? null,
            'family_blood_group' => $validated['family_blood_group'] ?? null,
            'address' => $validated['address'] ?? null,
            'job' => $validated['job'] ?? null,
            'ownership' => $validated['ownership'] ?? null,
            'residence_number' => $validated['residence_number'] ?? null,
            'description' => $validated['description'] ?? null,
            'skills' => $validated['family_skills'] ?? [],
            'password' => Hash::make('123456789'),
        ]);

        if (!empty($validated['members'])) {
            $members = array_map(function ($member) {
                return new Member([
                    'name' => $member['name'],
                    'relationship' => $member['relationship'] ?? null,
                    'phone' => $member['phone'] ?? null,
                    'age' => $member['age'] ?? null,
                    'job_education' => $member['job_education'] ?? null,
                    'blood_group' => $member['blood_group'] ?? null,
                    'skills' => $member['skills'] ?? [],
                ]);
            }, $validated['members']);

            $family->members()->saveMany($members);
        }

        return response()->json([
            'message' => 'Family registered successfully',
            'family' => $family->load('members'),
            'default_password' => '123456789',
            'status' => 'success',
        ]);
    }

    public function getSkills()
    {
        $skills = Skill::select('id', 'name')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Skills fetched successfully',
            'data' => $skills,
        ]);
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image',
        ]);

        $family = $request->user();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'family_' . $family->id . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();

            $file->storeAs('public/family_images', $filename);

            $dbPath = 'storage/family_images/' . $filename;

            if ($family->image && Storage::exists('public/' . str_replace('storage/', '', $family->image))) {
                Storage::delete('public/' . str_replace('storage/', '', $family->image));
            }

            $family->image = $dbPath;
            $family->save();
        }

        return response()->json([
            'message' => 'Image uploaded successfully',
            'image_url' => asset($family->image),
        ]);
    }

    public function deleteAccount(Request $request)
    {
        try {
            DB::beginTransaction();

            $family = Auth::user();

            if (!$family) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            $family->delete();

            $family->tokens()->delete();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Account deleted successfully!'
            ], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
