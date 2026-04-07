<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return redirect()->route('register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'nickname' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users|max:255',
            'age' => 'required|integer|min:0',
            'address' => 'required|string',
            'contact_number' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'name' => 'required|string|max:255', // Keep for compatibility
        ]);

        User::create($request->all());

        return redirect()->route('users.index')->with('success', 'User registered successfully.');
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'nickname' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'age' => 'required|integer|min:0',
            'address' => 'required|string',
            'contact_number' => 'required|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'name' => 'required|string|max:255',
        ]);

        $data = $request->all();
        if (!empty($data['password'])) {
            $data['password'] = $request->password;
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}

