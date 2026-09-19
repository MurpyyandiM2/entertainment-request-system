<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\EntertainmentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $stats = [
            'total'        => EntertainmentRequest::whereIn('status', ['Pending', 'Acknowledged', 'Approved'])->count(),
            'menunggu'     => EntertainmentRequest::where('status', 'Pending')->count(),
            'acknowledged' => EntertainmentRequest::where('status', 'Acknowledged')->count(),
            'disetujui'    => EntertainmentRequest::whereIn('status', ['Approved', 'Authorized'])->count(),
            'ditolak'      => EntertainmentRequest::where('status', 'Rejected')->count(),
            'users'        => User::count(),
        ];

        $departments = EntertainmentRequest::select('department')
            ->whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->pluck('department');

        $statuses = ['Pending', 'Acknowledged', 'Approved', 'Authorized', 'Rejected'];

        $filters = [
            'department' => $request->input('department'),
            'status'     => $request->input('status'),
            'search'     => $request->input('search'),
        ];

        $query = EntertainmentRequest::with('user');

        if (!empty($filters['department'])) {
            $query->where('department', $filters['department']);
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('request_no', 'like', "%{$search}%")
                  ->orWhere('guest_name', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }

        $recentRequests = $query->latest()->paginate(10)->withQueryString();

        return view('admin.dashboard', compact('stats', 'departments', 'statuses', 'filters', 'recentRequests'));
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
            'department' => 'nullable|string|max:255',
            'gender'     => 'required|in:Male,Female',
        ]);

        User::create([
            'name'       => $validated['name'],
            'username'   => $validated['username'],
            'email'      => $validated['email'] ?? null,
            'password'   => Hash::make($validated['password'] ?? '123456'),
            'role'       => $validated['role'],
            'department' => $validated['department'] ?? '',
            'gender'     => $validated['gender'] ?? 'Male',
        ]);

        return back()->with('success', 'New user has been created successfully.');
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'username'   => 'required|string|max:255|unique:users,username,' . $id,
            'email'      => 'nullable|email|max:255',
            'role'       => 'required|in:staff,Head of Department,Financial Controller,General Manager,Cost Control,Admin',
            'department' => 'nullable|string|max:255',
            'gender'     => 'required|in:Male,Female',
            'password'   => 'nullable|string|min:6',
        ]);

        $user->name       = $validated['name'];
        $user->username   = $validated['username'];
        $user->email      = $validated['email'] ?? null;
        $user->role       = $validated['role'];
        $user->department = $validated['department'] ?? '';
        $user->gender     = $validated['gender'] ?? 'Male';

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return back()->with('success', 'User data has been updated successfully.');
    }

    public function resetUserPassword($id)
    {
        $user = User::findOrFail($id);
        $user->password = Hash::make('123456');
        $user->save();

        return back()->with('success', "Password for {$user->name} has been reset to default (123456).");
    }

    public function destroyUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return back()->with('success', 'User has been deleted successfully.');
    }
}