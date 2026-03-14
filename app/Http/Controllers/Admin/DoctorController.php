<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DoctorController extends Controller
{

    public function index()
    {
        // $doctors = User::all();
        $doctors = User::where('role_id', 2)->get();
        return view('admin.doctor.index', compact('doctors'));
    }

    public function create()
    {
        return view('admin.doctor.create');
    }


    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'mobile' => 'nullable|regex:/^\d{10}$/',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'mobile' => $validatedData['mobile'],
            'password' => Hash::make($validatedData['password']),
        ]);

        return redirect()->route('admin.doctor.index')->with('success', 'Doctor created successfully!');
    }

    public function edit($id)
    {
        $doctor = User::findOrFail($id);
        return view('admin.doctor.edit', compact('doctor'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id, // Exclude current user from unique check
            'mobile' => 'nullable|regex:/^\d{10}$/',
            // 'password' => 'required|confirmed|min:8',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile = $request->mobile;

        // Only update the password if it's not empty
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.doctor.index')->with('success', 'Doctor updated successfully');
    }

    function delete($id)
    {
        $student = User::find($id);
        $student->delete();


    }


}
