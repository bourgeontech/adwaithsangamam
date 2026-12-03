<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Number;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NumberController extends Controller
{
    public function index(Request $request)
    {
        $query = Number::query();
    
        if ($request->has('keyword') && !empty($request->keyword)) {
            $search = $request->keyword;
            $query->where('name', 'LIKE', "%{$search}%");
        }
    
        $numbers = $query->latest()->paginate(10);
    
        return view('admin.numbers.index', compact('numbers'));
    }
    

    public function create()
    {
        return view('admin.numbers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required',
        ]);

        Number::create([
            'name' => $validated['name'],
            'number' => $validated['number'],
        ]);

        return redirect()->route('numbers.index')->with('success', 'Number created successfully!');
    }

    public function edit($id)
    {
        $number = Number::findOrFail($id);
        return view('admin.numbers.edit', compact('number'));
    }    

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required',
        ]);

        $number = Number::findOrFail($id);

        $number->name = $request->name;
        $number->number = $request->number;

        $number->save();

        return redirect()->route('numbers.index')->with('success', 'Number updated successfully.');
    }


    public function destroy(Number $number)
    {
        $number->delete();

        return redirect()->route('numbers.index')->with('success', 'Number deleted successfully.');
    }

}

