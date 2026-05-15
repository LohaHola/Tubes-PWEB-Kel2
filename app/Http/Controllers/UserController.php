<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // List all users
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    // Update a user's role
    public function updateRole(Request $request, User $user)
    {
        // Prevent admin from changing their own role
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak bisa mengubah role akun sendiri.');
        }

        $request->validate([
            'role' => 'required|in:admin,user',
        ]);

        $user->update(['role' => $request->role]);

        return back()->with('success', 'Role ' . $user->name . ' berhasil diubah menjadi ' . $request->role . '.');
    }
}
