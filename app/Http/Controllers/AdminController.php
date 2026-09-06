<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\EntertainmentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total'    => EntertainmentRequest::count(),
            'menunggu' => EntertainmentRequest::whereIn('status', ['Pending', 'Acknowledged'])->count(),
            'disetujui'=> EntertainmentRequest::whereIn('status', ['Approved', 'Authorized'])->count(),
            'ditolak'  => EntertainmentRequest::where('status', 'Rejected')->count(),
            'users'    => User::count(),
        ];

        $recentRequests = EntertainmentRequest::with('user')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recentRequests'));
    }

    public function users()
    {
        $users = User::orderBy('name')->get();
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'username'   => 'required|string|max:255|unique:users,username',
            'email'      => 'nullable|email|max:255',
            'password'   => 'nullable|string|min:6',
            'role'       => 'required|in:staff,Head of Department,Financial Controller,General Manager,Cost Control,Admin',
            'department' => 'required|string|max:255',
        ]);

        User::create([
            'name'       => $validated['name'],
            'username'   => $validated['username'],
            'email'      => $validated['email'] ?? null,
            'password'   => Hash::make($validated['password'] ?? '123456'),
            'role'       => $validated['role'],
            'department' => $validated['department'],
        ]);

        return back()->with('success', 'User baru berhasil ditambahkan.');
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'username'   => 'required|string|max:255|unique:users,username,' . $id,
            'email'      => 'nullable|email|max:255',
            'role'       => 'required|in:staff,Head of Department,Financial Controller,General Manager,Cost Control,Admin',
            'department' => 'required|string|max:255',
            'password'   => 'nullable|string|min:6',
        ]);

        $user->name       = $validated['name'];
        $user->username   = $validated['username'];
        $user->email      = $validated['email'] ?? null;
        $user->role       = $validated['role'];
        $user->department = $validated['department'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return back()->with('success', 'Data user berhasil diperbarui.');
    }

    public function resetUserPassword($id)
    {
        $user = User::findOrFail($id);
        $user->password = Hash::make('123456');
        $user->save();

        return back()->with('success', "Password {$user->name} direset ke 123456.");
    }

    public function destroyUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return back()->with('success', 'User berhasil dihapus.');
    }
}