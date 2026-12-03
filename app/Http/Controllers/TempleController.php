<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Temple;
use App\Models\OtpVerification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class TempleController extends Controller
{


public function storeAjax(Request $request)
{
    try {

       $request->validate([
    'name' => 'required|string|max:255',
    'pincode' => 'required',
    'mobile' => 'required|digits:10|unique:temples,mobile',
    'state' => 'required',
    'district' => 'required',
    'area' => 'required',
    'photo' => 'required|image|mimes:jpg,jpeg,png|max:5048' // ✅ added
], [
    'mobile.unique' => 'This mobile number is already registered for a temple.',
    'photo.required' => 'Temple photo is required.',
    'photo.image' => 'File must be an image.',
    'photo.mimes' => 'Only JPG, JPEG, PNG allowed.',
    'photo.max' => 'Image size must be less than 5MB.'
]);
$photoPath = null;

if ($request->hasFile('photo')) {

    $file = $request->file('photo');

    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

    $file->move(public_path('uploads/temples'), $filename);

    $photoPath = 'uploads/temples/' . $filename;
}
        $temple = Temple::create([
            'name' => $request->name,
            'pincode' => $request->pincode,
            'state' => $request->state,
            'district' => $request->district,
            'area' => $request->area,
            'mobile' => $request->mobile,
            'photo' => $photoPath,
            'created_by' => auth()->guard('devotee')->id()
        ]);

        return response()->json([
            'status' => true,
            'temple' => $temple
        ]);

    } catch (ValidationException $e) {

        return response()->json([
            'status' => false,
            'errors' => $e->errors()
        ], 422);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'error' => $e->getMessage()
        ]);

    }
}
}