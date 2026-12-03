<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PasswordUpdateRequest;
use App\Http\Requests\Admin\ProfileRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;

class ProfileController extends Controller
{

    public function index(Request $request)
    {
        $user = $request->user()->load('roles');
        return view('admin.profiles.index', compact('user'));
    }

    public function edit($id)
    {
        $user = User::find($id);
        return view('admin.profiles.edit', compact('user'));
    }
    

    public function update(ProfileRequest $request, $id)
    {

        $user = User::findOrFail($id);

        DB::beginTransaction();
        try {
            $input = $request->validated();
            $user->update($input);
            \LogActivity::addToLog('Profile updated successfully : '.$user->name);
    
            DB::commit();
    
            return redirect()->route('profiles.index')->with('success', 'Profile updated!');
        } catch (Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('warning', 'Something Went Wrong! Try Again');
        }
    }

    public function updatepassword(PasswordUpdateRequest $request, $id)
    {
        $user = User::findOrFail($id);

        DB::beginTransaction();
        try {
            $input = $request->validated();

            // dd($user->password);
            
            if (!Hash::check($input['old_password'], $user->password)) {
                return redirect()->back()->withErrors(['old_password' => 'The old password you entered is incorrect.']);
            }

            $user->update([
                'password' => Hash::make($input['password'])
            ]);

            \LogActivity::addToLog('Password updated successfully : '.$user->name);
            DB::commit();

            return redirect()->route('profiles.index')->with('success', 'Password updated!');
        } catch (Throwable $e) {
            DB::rollback();
            return redirect()->back()->with('warning', 'Something Went Wrong! Try Again');
        }
    }
}
