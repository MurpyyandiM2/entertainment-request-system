@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- ===== HERO HEADER ===== --}}
    <div class="bg-gradient-to-r from-gray-800 via-gray-900 to-black rounded-2xl p-6 md:p-8 text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="absolute -right-10 -bottom-10 w-60 h-60 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-10 -top-10 w-48 h-48 bg-indigo-500/10 rounded-full blur-2xl pointer-events-none"></div>

        <div class="relative z-10">
            <div class="flex items-center space-x-2 text-xs font-semibold text-blue-400 uppercase tracking-widest mb-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <span>Admin Console &bull; Access Management</span>
            </div>
            <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight uppercase">User Management</h2>
            <p class="text-sm text-gray-300 mt-2 max-w-xl leading-relaxed">
                Manage user credentials, role permissions, departmental assignments, and system security from one unified panel.
            </p>
        </div>

        <div class="relative z-10 flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('admin.dashboard') }}" 
               class="inline-flex items-center px-4 py-2.5 rounded-xl border border-gray-700 bg-gray-800/80 hover:bg-gray-700 text-gray-200 text-sm font-semibold transition backdrop-blur-sm shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Dashboard
            </a>
            <button type="button" onclick="document.getElementById('addModal').classList.remove('hidden')"
                    class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white rounded-xl text-sm font-bold shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 transition hover:-translate-y-0.5">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Add New User
            </button>
        </div>
    </div>

    {{-- ===== STATS OVERVIEW ===== --}}
    @php
        $totalUsers = $users->count();
        $hodCount   = $users->where('role', 'Head of Department')->count();
        $execCount  = $users->whereIn('role', ['Financial Controller', 'General Manager', 'Cost Control'])->count();
        $adminCount = $users->where('role', 'Admin')->count();
    @endphp
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        {{-- Total Users --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Accounts</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $totalUsers }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Active users in system</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>

        {{-- Head of Department --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Dept. Heads (HOD)</p>
                <p class="text-3xl font-extrabold text-blue-600 mt-1">{{ $hodCount }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Department approvers</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
        </div>

        {{-- Executive Approvers --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Executives</p>
                <p class="text-3xl font-extrabold text-purple-600 mt-1">{{ $execCount }}</p>
                <p class="text-xs text-gray-400 mt-0.5">GM, FC & Cost Control</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
        </div>

        {{-- Admins --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Administrators</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $adminCount }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Full system control</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-gray-900 text-white flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- ===== FLASH ALERTS ===== --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-xl flex items-center justify-between shadow-sm">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg bg-green-100 text-green-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <span class="text-sm font-semibold">{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-900">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl flex items-center justify-between shadow-sm">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg bg-red-100 text-red-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <span class="text-sm font-semibold">{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-900">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl shadow-sm">
            <div class="flex items-center space-x-2 font-bold text-sm mb-2 text-red-900">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Please fix the following validation errors:</span>
            </div>
            <ul class="list-disc pl-7 text-sm space-y-1">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ===== SEARCH & FILTER BAR ===== --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-4 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="relative w-full md:w-80">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <input type="text" id="userSearchInput" onkeyup="filterUsers()" 
                   placeholder="Search by name, username, dept..." 
                   class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
        </div>

        <div class="flex items-center space-x-3 w-full md:w-auto">
            <div class="w-full md:w-56">
                <select id="roleFilterSelect" onchange="filterUsers()" 
                        class="w-full py-2.5 px-3 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                    <option value="">All Roles</option>
                    <option value="Admin">Admin</option>
                    <option value="General Manager">General Manager</option>
                    <option value="Financial Controller">Financial Controller</option>
                    <option value="Head of Department">Head of Department</option>
                    <option value="Cost Control">Cost Control</option>
                    <option value="staff">Staff</option>
                </select>
            </div>

            <span id="userCountBadge" class="shrink-0 text-xs font-semibold px-3 py-2 bg-gray-100 text-gray-600 rounded-xl border border-gray-200">
                {{ $totalUsers }} users
            </span>
        </div>
    </div>

    {{-- ===== USER DIRECTORY TABLE ===== --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200" id="usersTable">
                <thead class="bg-gray-50/80">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">User Profile</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Email Address</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Department</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Role & Permission</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Gender</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white" id="usersTableBody">
                    @foreach($users as $user)
                        @php
                            // Role Badge Styling
                            $badgeStyles = [
                                'Admin' => 'bg-gray-900 text-white border-gray-900 shadow-sm',
                                'General Manager' => 'bg-purple-50 text-purple-700 border-purple-200',
                                'Financial Controller' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'Head of Department' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'Cost Control' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'staff' => 'bg-gray-100 text-gray-700 border-gray-200',
                            ];

                            // Generate Initials
                            $words = explode(' ', trim($user->name));
                            $initials = '';
                            foreach (array_slice($words, 0, 2) as $w) {
                                $initials .= strtoupper(substr($w, 0, 1));
                            }
                            if (empty($initials)) $initials = 'U';

                            // Avatar Colors
                            $avatarGradients = [
                                'Admin' => 'from-gray-800 to-black text-white',
                                'General Manager' => 'from-purple-600 to-indigo-700 text-white',
                                'Financial Controller' => 'from-emerald-600 to-teal-700 text-white',
                                'Head of Department' => 'from-blue-600 to-cyan-700 text-white',
                                'Cost Control' => 'from-indigo-500 to-purple-600 text-white',
                                'staff' => 'from-gray-600 to-slate-700 text-white',
                            ];
                            $avatarGrad = $avatarGradients[$user->role] ?? 'from-gray-500 to-gray-700 text-white';
                        @endphp
                        <tr class="user-row hover:bg-blue-50/30 transition-colors"
                            data-name="{{ strtolower($user->name) }}"
                            data-username="{{ strtolower($user->username) }}"
                            data-email="{{ strtolower($user->email ?? '') }}"
                            data-department="{{ strtolower($user->department) }}"
                            data-role="{{ $user->role }}"
                            data-gender="{{ $user->gender ?? 'Male' }}">
                            
                            {{-- User Profile --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $avatarGrad }} flex items-center justify-center font-bold text-xs shadow-sm shrink-0 tracking-wider">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900 text-sm flex items-center space-x-2">
                                            <span>{{ $user->name }}</span>
                                            @if($user->id === auth()->id())
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-green-100 text-green-800 border border-green-200">You</span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-gray-500 font-mono mt-0.5">
                                            <span>@</span>{{ $user->username }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Email --}}
                            <td class="px-6 py-4 text-sm">
                                @if($user->email)
                                    <div class="flex items-center text-gray-700">
                                        <svg class="w-3.5 h-3.5 text-gray-400 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="truncate max-w-xs">{{ $user->email }}</span>
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400 italic">No email provided</span>
                                @endif
                            </td>

                            {{-- Department --}}
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-gray-100 text-gray-700 border border-gray-200/60">
                                    <svg class="w-3 h-3 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    {{ $user->department ?: '-' }}
                                </span>
                            </td>

                            {{-- Role --}}
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $badgeStyles[$user->role] ?? 'bg-gray-100 text-gray-800' }}">
                                    @if($user->role === 'Admin')
                                        <svg class="w-3 h-3 mr-1 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                    @endif
                                    {{ $user->role }}
                                </span>
                            </td>

                            {{-- Gender --}}
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold {{ ($user->gender ?? 'Male') === 'Female' ? 'bg-pink-50 text-pink-700 border border-pink-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                                    {{ $user->gender ?? 'Male' }} ({{ ($user->gender ?? 'Male') === 'Female' ? 'Ms.' : 'Mr.' }})
                                </span>
                            </td>

                            {{-- Action Buttons --}}
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center space-x-1.5">
                                    {{-- Edit Button --}}
                                    <button type="button"
                                            onclick="openEditModal(this)"
                                            data-url="{{ route('admin.users.update', $user->id) }}"
                                            data-name="{{ $user->name }}"
                                            data-username="{{ $user->username }}"
                                            data-email="{{ $user->email }}"
                                            data-department="{{ $user->department }}"
                                            data-role="{{ $user->role }}"
                                            data-gender="{{ $user->gender ?? 'Male' }}"
                                            title="Edit user details"
                                            class="p-2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>

                                    {{-- Reset Password Button --}}
                                    <form action="{{ route('admin.users.reset', $user->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Reset password for {{ $user->name }} to default (123456)?')">
                                        @csrf
                                        <button type="submit" 
                                                title="Reset password to 123456"
                                                class="p-2 text-amber-600 hover:text-amber-800 hover:bg-amber-50 rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                            </svg>
                                        </button>
                                    </form>

                                    {{-- Delete Button --}}
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline" 
                                              onsubmit="return confirm('Are you sure you want to delete user {{ $user->name }}? This action cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    title="Delete user"
                                                    class="p-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @else
                                        <span class="p-2 text-gray-300 cursor-not-allowed" title="Cannot delete current logged-in account">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                            </svg>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Empty Search Results State --}}
        <div id="emptySearchState" class="hidden p-12 text-center">
            <div class="w-16 h-16 rounded-full bg-gray-100 text-gray-400 mx-auto flex items-center justify-center mb-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <h4 class="text-base font-bold text-gray-800">No users found</h4>
            <p class="text-sm text-gray-500 mt-1">Try adjusting your search query or role filter.</p>
        </div>
    </div>
</div>

{{-- ===== MODAL TAMBAH USER ===== --}}
<div id="addModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden border border-gray-100 transform transition-all">
        {{-- Modal Header --}}
        <div class="bg-gradient-to-r from-gray-800 to-gray-900 px-6 py-5 text-white flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600/30 border border-blue-400/30 flex items-center justify-center text-blue-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold">Add New User</h3>
                    <p class="text-xs text-gray-300 mt-0.5">Register a new system user account</p>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')"
                    class="text-gray-400 hover:text-white rounded-lg p-1.5 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Modal Body --}}
        <form action="{{ route('admin.users.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required 
                           class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition" 
                           placeholder="e.g. Axel Pratama">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Username <span class="text-red-500">*</span></label>
                    <input type="text" name="username" required 
                           class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition" 
                           placeholder="e.g. axel">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Email Address</label>
                    <input type="email" name="email" 
                           placeholder="user@granmahakam.com" 
                           class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Department <span class="text-xs text-gray-400 font-normal">(Optional)</span></label>
                    <select name="department" 
                            class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                        <option value="">None / Not Applicable (-)</option>
                        <option value="Front Office">Front Office (FO)</option>
                        <option value="Sales & Marketing">Sales & Marketing (RSM)</option>
                        <option value="Security">Security (SEC)</option>
                        <option value="Human Resources">Human Resources (HRD)</option>
                        <option value="Executive Office">Executive Office (EO)</option>
                        <option value="Engineering">Engineering (PM)</option>
                        <option value="Housekeeping">Housekeeping (HK)</option>
                        <option value="Finance">Finance (FIN)</option>
                        <option value="Food & Beverage Product/Kitchen">Food & Beverage Product/Kitchen (FBP)</option>
                        <option value="Legran">Legran (CS)</option>
                        <option value="Bar & Lounge">Bar & Lounge (LB)</option>
                        <option value="Room Service">Room Service (RS)</option>
                        <option value="Marketing Communication">Marketing Communication (PR)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Gender <span class="text-red-500">*</span></label>
                    <select name="gender" required 
                            class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                        <option value="Male">Male (Mr.)</option>
                        <option value="Female">Female (Ms.)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Role <span class="text-red-500">*</span></label>
                    <select name="role" required 
                            class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                        <option value="staff">Staff</option>
                        <option value="Head of Department">Head of Department</option>
                        <option value="Financial Controller">Financial Controller</option>
                        <option value="General Manager">General Manager</option>
                        <option value="Cost Control">Cost Control</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Initial Password</label>
                    <input type="text" name="password" 
                           placeholder="Default: 123456" 
                           class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                    <span class="text-[11px] text-gray-400 mt-1 block">Default: <strong>123456</strong></span>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" 
                        class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 text-sm font-semibold transition">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white rounded-xl text-sm font-bold shadow-md shadow-blue-500/20 transition">
                    Save User
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ===== MODAL EDIT USER ===== --}}
<div id="editModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden border border-gray-100 transform transition-all">
        {{-- Modal Header --}}
        <div class="bg-gradient-to-r from-gray-800 to-gray-900 px-6 py-5 text-white flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600/30 border border-blue-400/30 flex items-center justify-center text-blue-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold">Edit User Details</h3>
                    <p class="text-xs text-gray-300 mt-0.5">Update credentials and permissions</p>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')"
                    class="text-gray-400 hover:text-white rounded-lg p-1.5 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Modal Body --}}
        <form id="editForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="edit_name" required 
                           class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Username <span class="text-red-500">*</span></label>
                    <input type="text" name="username" id="edit_username" required 
                           class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Email Address</label>
                    <input type="email" name="email" id="edit_email" 
                           placeholder="user@granmahakam.com" 
                           class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Department <span class="text-xs text-gray-400 font-normal">(Optional)</span></label>
                    <select name="department" id="edit_department" 
                            class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                        <option value="">None / Not Applicable (-)</option>
                        <option value="Front Office">Front Office (FO)</option>
                        <option value="Sales & Marketing">Sales & Marketing (RSM)</option>
                        <option value="Security">Security (SEC)</option>
                        <option value="Human Resources">Human Resources (HRD)</option>
                        <option value="Executive Office">Executive Office (EO)</option>
                        <option value="Engineering">Engineering (PM)</option>
                        <option value="Housekeeping">Housekeeping (HK)</option>
                        <option value="Finance">Finance (FIN)</option>
                        <option value="Food & Beverage Product/Kitchen">Food & Beverage Product/Kitchen (FBP)</option>
                        <option value="Legran">Legran (CS)</option>
                        <option value="Bar & Lounge">Bar & Lounge (LB)</option>
                        <option value="Room Service">Room Service (RS)</option>
                        <option value="Marketing Communication">Marketing Communication (PR)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Gender <span class="text-red-500">*</span></label>
                    <select name="gender" id="edit_gender" required 
                            class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                        <option value="Male">Male (Mr.)</option>
                        <option value="Female">Female (Ms.)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Role <span class="text-red-500">*</span></label>
                    <select name="role" id="edit_role" required 
                            class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                        <option value="staff">Staff</option>
                        <option value="Head of Department">Head of Department</option>
                        <option value="Financial Controller">Financial Controller</option>
                        <option value="General Manager">General Manager</option>
                        <option value="Cost Control">Cost Control</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">New Password</label>
                    <input type="text" name="password" 
                           placeholder="Leave empty if unchanged" 
                           class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                    <span class="text-[11px] text-gray-400 mt-1 block">Leave empty if unchanged</span>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" 
                        class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 text-sm font-semibold transition">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white rounded-xl text-sm font-bold shadow-md shadow-blue-500/20 transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ===== JAVASCRIPT LOGIC ===== --}}
<script>
function openEditModal(btn) {
    document.getElementById('editForm').action = btn.dataset.url;
    document.getElementById('edit_name').value = btn.dataset.name;
    document.getElementById('edit_username').value = btn.dataset.username;
    document.getElementById('edit_email').value = btn.dataset.email || '';
    document.getElementById('edit_department').value = btn.dataset.department;
    document.getElementById('edit_role').value = btn.dataset.role;
    document.getElementById('edit_gender').value = btn.dataset.gender || 'Male';
    document.getElementById('editModal').classList.remove('hidden');
}

function filterUsers() {
    const query = document.getElementById('userSearchInput').value.toLowerCase().trim();
    const selectedRole = document.getElementById('roleFilterSelect').value;
    const rows = document.querySelectorAll('#usersTableBody tr.user-row');
    let visibleCount = 0;

    rows.forEach(row => {
        const name = row.dataset.name || '';
        const username = row.dataset.username || '';
        const email = row.dataset.email || '';
        const department = row.dataset.department || '';
        const role = row.dataset.role || '';

        const matchesQuery = !query || 
            name.includes(query) || 
            username.includes(query) || 
            email.includes(query) || 
            department.includes(query);

        const matchesRole = !selectedRole || role === selectedRole;

        if (matchesQuery && matchesRole) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    const emptyState = document.getElementById('emptySearchState');
    const badge = document.getElementById('userCountBadge');

    if (emptyState) {
        if (visibleCount === 0) {
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
        }
    }

    if (badge) {
        badge.textContent = visibleCount + ' users';
    }
}
</script>
@endsection