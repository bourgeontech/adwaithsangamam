<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::query();
    
        if ($request->has('keyword') && !empty($request->keyword)) {
            $search = $request->keyword;
            $query->where('name', 'LIKE', "%{$search}%");
        }
    
        $events = $query->latest()->paginate(10);
    
        return view('admin.events.index', compact('events'));
    }
    

    public function create()
    {
        $groups = Group::all();

        return view('admin.events.create',compact('groups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'datetime' => 'required|date',
            'scheduled_time' => 'required|date',
            'banner' => 'nullable|image',
            'description' => 'nullable|string',
            'group_id'       => 'nullable|exists:groups,id',
        ]);

        if ($request->hasFile('banner')) {
            $bannerPath = $request->file('banner')->store('banners', 'public');
        } else {
            $bannerPath = null;
        }

        Event::create([
            'name' => $validated['name'],
            'datetime' => $validated['datetime'],
            'scheduled_time' => $validated['scheduled_time'],
            'banner' => $bannerPath,
            'description' => $validated['description'] ?? null,
            'group_id' => $validated['group_id'] ?? null,
        ]);

        return redirect()->route('events.index')->with('success', 'Event created successfully!');
    }



    public function edit($id)
    {
        $event = Event::findOrFail($id);
        $groups = Group::all();
        return view('admin.events.edit', compact('event','groups'));
    }    

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'datetime' => 'required|date',
            'scheduled_time' => 'required|date',
            'description' => 'nullable|string',
            'banner' => 'nullable|image',
            'group_id'       => 'nullable|exists:groups,id',

        ]);

        $event = Event::findOrFail($id);

        $event->name = $request->name;
        $event->datetime = $request->datetime;
        $event->scheduled_time = $request->scheduled_time;
        $event->description = $request->description;
        $event->group_id = $request->group_id;

        if ($request->hasFile('banner')) {
            if ($event->banner && Storage::disk('public')->exists($event->banner)) {
                Storage::disk('public')->delete($event->banner);
            }

            $path = $request->file('banner')->store('banners', 'public');
            $event->banner = $path;
        }

        $event->save();

        return redirect()->route('events.index')->with('success', 'Event updated successfully.');
    }


    public function destroy(Event $event)
    {
        if ($event->banner && Storage::disk('public')->exists($event->banner)) {
            Storage::disk('public')->delete($event->banner);
        }

        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
    }

}

