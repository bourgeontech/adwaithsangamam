<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class UserActivitiesLog extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {

        $users = User::all();
        $query = ActivityLog::with('user');
        if (auth()->guard('admin')->user()->id == 1) {
            if (!is_null($request->user_id)) {
                $query->where('user_id', $request->user_id);
            }
            if (!is_null($request->date)) {
                $query->whereDate('created_at', $request->date);
            }
        } else {
            $query->where('user_id', auth()->guard('admin')->user()->id);
        }
        $activities = $query->latest()->paginate(20);
        $activities = $query->latest()->paginate(20);
        return view('admin.settings.activity-log',compact('activities','users'));
    }
}
