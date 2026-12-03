<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::query();
    
        if ($request->has('keyword') && !empty($request->keyword)) {
            $search = $request->keyword;
            $query->where('name', 'LIKE', "%{$search}%");
        }
    
        $complaints = $query->latest()->paginate(10);
    
        return view('admin.complaints.index', compact('complaints'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:0,1',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $complaint = Complaint::findOrFail($id);

        $complaint->status = $request->status;
        $complaint->remarks = $request->remarks;
        $complaint->save();

        return redirect()->route('complaints.show', $complaint->id)
            ->with('success', 'Complaint status updated successfully.');
    }

    public function show($id)
    {
        $complaint = Complaint::findOrFail($id);

        return view('admin.complaints.show', compact('complaint'));
    }

    

}

