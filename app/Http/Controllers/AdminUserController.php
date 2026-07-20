<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;

class AdminUserController extends Controller
{
   public function index()
{
    $users = User::latest()->paginate(10);
    return view('backend.pages.admin-users', compact('users'));
}
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'mobile' => 'nullable|string|max:20',
        'password' => 'required|string|min:6', // Added password validation
        'status' => 'required|in:Active,Disabled',
    ]);

    // Hash the password before saving
    $validated['password'] = bcrypt($validated['password']); 
    
    User::create($validated);
    return redirect()->back()->with('success', 'User added successfully.');
}

public function update(Request $request, $id)
{
    $user = User::findOrFail($id);
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'mobile' => 'nullable|string|max:20',
        'password' => 'nullable|string|min:6', // Password is optional on edit
        'status' => 'required|in:Active,Disabled',
    ]);

    // Only update password if a new one was provided
    if ($request->filled('password')) {
        $validated['password'] = bcrypt($request->password);
    } else {
        // Remove password from validated array so it doesn't overwrite the existing one with null
        unset($validated['password']);
    }

    $user->update($validated);
    return redirect()->back()->with('success', 'User updated successfully.');
}

public function destroy($id)
{
    User::findOrFail($id)->delete();
    return redirect()->back()->with('success', 'User deleted successfully.');
}
}
