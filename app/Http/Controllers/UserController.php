<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return response()->json(User::with(['role', 'hospital'])->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role_id' => 'required|exists:roles,id',
            'email' => 'required|email|unique:users',
            'hospital_id' => 'required|exists:hospitals,id', // Added hospital_id validation
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'role_id' => $request->role_id,
            'email' => $request->email,
            'hospital_id' => $request->hospital_id, // Added hospital_id
            'password' => Hash::make($request->password),
        ]);

        return response()->json(['message' => 'User created', 'user' => $user->load('role', 'hospital')], 201);
    }

    public function show($id)
    {
        $user = User::with(['role', 'hospital'])->find($id);
        if (!$user) return response()->json(['message' => 'User not found'], 404);

        return response()->json($user); // Simplified response structure
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) return response()->json(['message' => 'User not found'], 404);

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'role_id' => 'sometimes|required|exists:roles,id',
            'hospital_id' => 'sometimes|required|exists:hospitals,id', // Added hospital_id validation
            'email' => ['sometimes', 'required', 'email', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->update($request->only('name', 'role_id', 'email', 'hospital_id')); // Added hospital_id

        return response()->json(['message' => 'User updated', 'user' => $user->load('role', 'hospital')]);
    }

    public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) return response()->json(['message' => 'User not found'], 404);

        $user->delete();

        return response()->json(['message' => 'User deleted']);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['message' => 'Logged out successfully']);
    }
}