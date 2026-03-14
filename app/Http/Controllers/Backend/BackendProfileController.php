<?php

namespace App\Http\Controllers\Backend;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\User;
use Carbon\carbon;
use Hash;

class BackendProfileController extends Controller
{
    public function index()
    {
        return view('admin.profile.profile');
    }

    public function profileUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|string|email',
            'mobile' => 'required',
            'dob' => 'nullable|date_format:Y-m-d|before:today',
            'gender' => 'nullable|in:male,female',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'password' => 'nullable|string|min:8|confirmed',

        ]);

        $user = User::findOrFail($id);
        $data = $request->all();
        $data['email_verified_at'] = Carbon::now();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            $data['password'] = $user->password;
        }

        $user->update($data);
        return redirect('/admin/profile')->with('success', 'Your profile updated successfully.');
    }
}
