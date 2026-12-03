<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ComplaintController extends Controller
{
    public function index()
    {
        $family = Auth::user();

        $complaints = Complaint::where('family_id', $family->id)
            ->latest()
            ->get();

        return response()->json([
            'status'  => 'success',
            'data'    => $complaints,
        ], 200);
    }
    
    public function store(Request $request)
    {
        $family = Auth::user();

        $validator = Validator::make($request->all(), [
            'subject'     => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $complaint = Complaint::create([
            'family_id'   => $family->id,
            'subject'     => $request->subject,
            'description' => $request->description,
        ]);

        return response()->json([
            'status'   => 'success',
            'message'  => 'Complaint submitted successfully.',
            'data'     => $complaint,
        ], 201);
    }
}

