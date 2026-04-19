<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('id', '!=', auth()->id())->latest()->paginate(10);
        return view('user.index', compact('users'));
    }

    public function approve(User $user)
    {
        $user->update([
            'is_approved' => true,
        ]);

        return back()->with('success', 'Akun ' . $user->name . ' berhasil disetujui. User sekarang dapat login.');
    }

    public function reject(User $user)
    {
        $user->update([
            'is_approved' => false,
        ]);

        return back()->with('success', 'Akun ' . $user->name . ' berhasil dinonaktifkan.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'Akun ' . $user->name . ' berhasil dihapus.');
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,staff,viewer'
        ]);

        $user->update(['role' => $request->role]);
        return back()->with('success', 'Role ' . $user->name . ' berhasil diubah menjadi ' . ucfirst($request->role) . '.');
    }
}