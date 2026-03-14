<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ManagerController extends Controller
{

    public function index()
    {
        // $managers = User::all();
        $managers = User::where('role_id', 3)->get();
        return view('admin.manager.index', compact('managers'));
    }

    public function create()
    {
        return view('admin.manager.create');
    }


    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'role_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'role_id' => $validatedData['role_id'],
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
        ]);

        return redirect()->route('admin.manager.index')->with('success', 'Manager created successfully!');
    }

    public function edit($id)
    {
        $manager = User::findOrFail($id); // Find the user or throw a 404 error
        return view('admin.manager.edit', compact('manager')); // Pass the user to the edit view
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id, // Exclude current user from unique check
            'password' => 'nullable|confirmed|min:8', // Password is optional
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        // Only update the password if it's not empty
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.manager.index')->with('success', 'Manager updated successfully');
    }

    function delete($id)
    {
        $student = User::find($id);
        $student->delete();


    }
}
