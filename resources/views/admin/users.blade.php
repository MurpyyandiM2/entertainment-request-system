@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- ===== HERO BANNER ===== --}}
    <div class="bg-gradient-to-r from-gray-900 via-slate-900 to-black rounded-3xl p-6 md:p-8 text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row md:items-center md:justify-between gap-6 border border-slate-800/80">
        {{-- Ambient decorative glow --}}
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-10 -top-10 w-48 h-48 bg-indigo-500/10 rounded-full blur-2xl pointer-events-none"></div>

        <div class="relative z-10 space-y-2">
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-white/10 border border-white/10 text-xs font-semibold tracking-wide text-slate-200">
                <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <span>Admin Console &bull; Hotel Gran Mahakam</span>
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-white">
                User Access Management
            </h1>
            <p class="text-xs md:text-sm text-slate-300 max-w-xl leading-relaxed">
                Configure credential authority, departmental scopes, multi-tier approval permissions, and system security.
            </p>
        </div>

        <div class="relative z-10 flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('admin.dashboard') }}" 
               class="inline-flex items-center px-4 py-2.5 rounded-xl border border-slate-700 bg-slate-800/80 hover:bg-slate-700 text-slate-200 text-xs font-semibold tracking-wide uppercase transition hover:-translate-y-0.5 active:scale-95 shadow-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Dashboard
            </a>
            <button type="button" onclick="openAddModal()"
                    class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white rounded-xl text-xs font-bold tracking-wide uppercase shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 transition hover:-translate-y-0.5 active:scale-95">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Users --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-5 flex items-center justify-between hover:shadow-md hover:-translate-y-0.5 transition duration-200">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Accounts</p>
                <p class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-1 font-mono tracking-tight">{{ $totalUsers }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Active directory records</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>

        {{-- Head of Department --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-5 flex items-center justify-between hover:shadow-md hover:-translate-y-0.5 transition duration-200">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Dept. Heads (HOD)</p>
                <p class="text-2xl md:text-3xl font-extrabold text-sky-600 mt-1 font-mono tracking-tight">{{ $hodCount }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Level-1 approvers</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 border border-sky-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
        </div>

        {{-- Executive Approvers --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-5 flex items-center justify-between hover:shadow-md hover:-translate-y-0.5 transition duration-200">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Executives</p>
                <p class="text-2xl md:text-3xl font-extrabold text-indigo-600 mt-1 font-mono tracking-tight">{{ $execCount }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">GM, FC & Cost Control</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 border border-indigo-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
        </div>

        {{-- Administrators --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-5 flex items-center justify-between hover:shadow-md hover:-translate-y-0.5 transition duration-200">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Administrators</p>
                <p class="text-2xl md:text-3xl font-extrabold text-slate-900 mt-1 font-mono tracking-tight">{{ $adminCount }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Full system authority</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-900 text-white flex items-center justify-center shrink-0 shadow-sm">
                <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- ===== FLASH ALERTS ===== --}}
    @if(session('success'))
        <div class="bg-emerald-50/90 border border-emerald-200 text-emerald-900 px-5 py-4 rounded-2xl flex items-center justify-between shadow-sm backdrop-blur-sm animate-in fade-in duration-200">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <span class="text-xs md:text-sm font-semibold">{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.closest('.bg-emerald-50\\/90').remove()" class="text-emerald-700 hover:text-emerald-900 p-1 rounded-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50/90 border border-rose-200 text-rose-900 px-5 py-4 rounded-2xl flex items-center justify-between shadow-sm backdrop-blur-sm animate-in fade-in duration-200">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <span class="text-xs md:text-sm font-semibold">{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.closest('.bg-rose-50\\/90').remove()" class="text-rose-700 hover:text-rose-900 p-1 rounded-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-rose-50/90 border border-rose-200 text-rose-900 px-5 py-4 rounded-2xl shadow-sm backdrop-blur-sm">
            <div class="flex items-center space-x-2 font-bold text-xs md:text-sm mb-2 text-rose-950">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span>Please fix the following validation errors:</span>
            </div>
            <ul class="list-disc pl-7 text-xs space-y-1 text-rose-800">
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
                   class="w-full pl-10 pr-4 py-2.5 bg-gray-50/80 border border-gray-200 rounded-xl text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition placeholder:text-gray-400">
        </div>

        <div class="flex items-center space-x-3 w-full md:w-auto">
            <div class="w-full md:w-56">
                <select id="roleFilterSelect" onchange="filterUsers()" 
                        class="w-full py-2.5 px-3 bg-gray-50/80 border border-gray-200 rounded-xl text-xs md:text-sm font-medium focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition text-gray-700">
                    <option value="">All Roles</option>
                    <option value="Admin">Admin</option>
                    <option value="General Manager">General Manager</option>
                    <option value="Financial Controller">Financial Controller</option>
                    <option value="Head of Department">Head of Department</option>
                    <option value="Cost Control">Cost Control</option>
                    <option value="staff">Staff</option>
                </select>
            </div>

            <span id="userCountBadge" class="shrink-0 text-xs font-mono font-semibold px-3 py-2 bg-slate-100 text-slate-700 rounded-xl border border-slate-200">
                {{ $totalUsers }} users
            </span>
        </div>
    </div>

    {{-- ===== USER DIRECTORY TABLE (NO HORIZONTAL SCROLL) ===== --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 overflow-hidden">
        <div class="w-full overflow-x-hidden">
            <table class="w-full table-auto divide-y divide-gray-200/70" id="usersTable">
                <thead class="bg-gray-50/90 text-gray-400">
                    <tr>
                        <th class="px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider">User Profile</th>
                        <th class="px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider">Email Address</th>
                        <th class="px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider">Department</th>
                        <th class="px-4 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider">Role & Permission</th>
                        <th class="px-3 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider">Gender</th>
                        <th class="px-4 py-3.5 text-center text-[11px] font-bold uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white" id="usersTableBody">
                    @foreach($users as $user)
                        @php
                            // Role Badge Styling
                            $badgeStyles = [
                                'Admin' => 'bg-slate-900 text-white border-slate-800 shadow-sm',
                                'General Manager' => 'bg-purple-50 text-purple-700 border-purple-200',
                                'Financial Controller' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'Head of Department' => 'bg-sky-50 text-sky-700 border-sky-200',
                                'Cost Control' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'staff' => 'bg-slate-100 text-slate-700 border-slate-200',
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
                                'Admin' => 'from-slate-800 to-black text-white ring-amber-400/30',
                                'General Manager' => 'from-purple-600 to-indigo-700 text-white ring-purple-400/20',
                                'Financial Controller' => 'from-emerald-600 to-teal-700 text-white ring-emerald-400/20',
                                'Head of Department' => 'from-sky-600 to-cyan-700 text-white ring-sky-400/20',
                                'Cost Control' => 'from-indigo-600 to-purple-700 text-white ring-indigo-400/20',
                                'staff' => 'from-slate-600 to-slate-800 text-white ring-slate-400/20',
                            ];
                            $avatarGrad = $avatarGradients[$user->role] ?? 'from-gray-600 to-gray-800 text-white ring-gray-400/20';
                        @endphp
                        <tr class="user-row hover:bg-slate-50/70 transition-colors duration-150"
                            data-name="{{ strtolower($user->name) }}"
                            data-username="{{ strtolower($user->username) }}"
                            data-email="{{ strtolower($user->email ?? '') }}"
                            data-department="{{ strtolower($user->department) }}"
                            data-role="{{ $user->role }}"
                            data-gender="{{ $user->gender ?? 'Male' }}">
                            
                            {{-- User Profile --}}
                            <td class="px-4 py-3.5">
                                <div class="flex items-center space-x-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br {{ $avatarGrad }} ring-2 ring-offset-1 flex items-center justify-center font-bold text-xs shadow-sm shrink-0 tracking-wider">
                                        {{ $initials }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-gray-900 text-xs md:text-sm flex items-center space-x-1.5 truncate">
                                            <span class="truncate">{{ $user->name }}</span>
                                            @if($user->id === auth()->id())
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 shrink-0">You</span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-gray-500 font-mono mt-0.5">
                                            <span>@</span>{{ $user->username }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Email Address --}}
                            <td class="px-4 py-3.5 text-xs text-gray-700">
                                @if($user->email)
                                    <div class="flex items-center space-x-1.5 text-gray-700 truncate max-w-[200px]" title="{{ $user->email }}">
                                        <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="truncate">{{ $user->email }}</span>
                                    </div>
                                @else
                                    <span class="text-[11px] text-gray-400">&mdash;</span>
                                @endif
                            </td>

                            {{-- Department --}}
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-gray-100 text-gray-700 border border-gray-200/60 max-w-[170px] truncate" title="{{ $user->department ?: '-' }}">
                                    <svg class="w-3 h-3 mr-1 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <span class="truncate">{{ $user->department ?: '-' }}</span>
                                </span>
                            </td>

                            {{-- Role --}}
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $badgeStyles[$user->role] ?? 'bg-gray-100 text-gray-800' }}">
                                    @if($user->role === 'Admin')
                                        <svg class="w-3 h-3 mr-1 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                    @endif
                                    {{ $user->role }}
                                </span>
                            </td>

                            {{-- Gender --}}
                            <td class="px-3 py-3.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold {{ ($user->gender ?? 'Male') === 'Female' ? 'bg-pink-50 text-pink-700 border border-pink-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                                    {{ ($user->gender ?? 'Male') === 'Female' ? 'Ms.' : 'Mr.' }}
                                </span>
                            </td>

                            {{-- Action Buttons --}}
                            <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                <div class="inline-flex items-center space-x-1">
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
                                            class="p-2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition active:scale-95">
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
                                                class="p-2 text-amber-600 hover:text-amber-800 hover:bg-amber-50 rounded-lg transition active:scale-95">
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
                                                    class="p-2 text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-lg transition active:scale-95">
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
            <div class="w-14 h-14 rounded-2xl bg-gray-100 text-gray-400 mx-auto flex items-center justify-center mb-3">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <h4 class="text-sm font-bold text-gray-800">No users match your filter</h4>
            <p class="text-xs text-gray-500 mt-1">Try adjusting your search query or role filter.</p>
        </div>
    </div>
</div>

{{-- ===== MODAL TAMBAH USER ===== --}}
<div id="addModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden border border-gray-100 transform transition-all duration-200">
        {{-- Modal Header --}}
        <div class="bg-gradient-to-r from-gray-900 via-slate-900 to-black px-6 py-5 text-white flex items-center justify-between border-b border-slate-800">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-2xl bg-blue-600/30 border border-blue-400/30 flex items-center justify-center text-blue-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-white">Add New User</h3>
                    <p class="text-[11px] text-slate-300">Register a new system user account</p>
                </div>
            </div>
            <button type="button" onclick="closeAddModal()"
                    class="text-slate-400 hover:text-white rounded-xl p-1.5 hover:bg-white/10 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Modal Body --}}
        <form action="{{ route('admin.users.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Full Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required 
                           class="w-full border border-gray-300 bg-gray-50/70 p-2.5 rounded-xl text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition" 
                           placeholder="e.g. Axel Pratama">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Username <span class="text-rose-500">*</span></label>
                    <input type="text" name="username" required 
                           class="w-full border border-gray-300 bg-gray-50/70 p-2.5 rounded-xl text-xs md:text-sm font-mono focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition" 
                           placeholder="e.g. axel">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Email Address</label>
                    <input type="email" name="email" 
                           placeholder="user@granmahakam.com" 
                           class="w-full border border-gray-300 bg-gray-50/70 p-2.5 rounded-xl text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Department</label>
                    <select name="department" 
                            class="w-full border border-gray-300 bg-gray-50/70 p-2.5 rounded-xl text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition text-gray-800">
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
                    <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Gender <span class="text-rose-500">*</span></label>
                    <select name="gender" required 
                            class="w-full border border-gray-300 bg-gray-50/70 p-2.5 rounded-xl text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition text-gray-800">
                        <option value="Male">Male (Mr.)</option>
                        <option value="Female">Female (Ms.)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Role <span class="text-rose-500">*</span></label>
                    <select name="role" required 
                            class="w-full border border-gray-300 bg-gray-50/70 p-2.5 rounded-xl text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition text-gray-800">
                        <option value="staff">Staff</option>
                        <option value="Head of Department">Head of Department</option>
                        <option value="Financial Controller">Financial Controller</option>
                        <option value="General Manager">General Manager</option>
                        <option value="Cost Control">Cost Control</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Initial Password</label>
                    <input type="text" name="password" 
                           placeholder="Default: 123456" 
                           class="w-full border border-gray-300 bg-gray-50/70 p-2.5 rounded-xl text-xs md:text-sm font-mono focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition">
                    <span class="text-[10px] text-gray-400 mt-1 block">Default: <strong>123456</strong></span>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeAddModal()" 
                        class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 text-xs font-semibold uppercase tracking-wide transition active:scale-95">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white rounded-xl text-xs font-bold uppercase tracking-wide shadow-md shadow-blue-500/20 transition hover:-translate-y-0.5 active:scale-95">
                    Save User
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ===== MODAL EDIT USER ===== --}}
<div id="editModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden border border-gray-100 transform transition-all duration-200">
        {{-- Modal Header --}}
        <div class="bg-gradient-to-r from-gray-900 via-slate-900 to-black px-6 py-5 text-white flex items-center justify-between border-b border-slate-800">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-2xl bg-blue-600/30 border border-blue-400/30 flex items-center justify-center text-blue-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-white">Edit User Details</h3>
                    <p class="text-[11px] text-slate-300">Update account credentials and permission scopes</p>
                </div>
            </div>
            <button type="button" onclick="closeEditModal()"
                    class="text-slate-400 hover:text-white rounded-xl p-1.5 hover:bg-white/10 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Modal Body --}}
        <form id="editForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Full Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="edit_name" required 
                           class="w-full border border-gray-300 bg-gray-50/70 p-2.5 rounded-xl text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Username <span class="text-rose-500">*</span></label>
                    <input type="text" name="username" id="edit_username" required 
                           class="w-full border border-gray-300 bg-gray-50/70 p-2.5 rounded-xl text-xs md:text-sm font-mono focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Email Address</label>
                    <input type="email" name="email" id="edit_email" 
                           placeholder="user@granmahakam.com" 
                           class="w-full border border-gray-300 bg-gray-50/70 p-2.5 rounded-xl text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Department</label>
                    <select name="department" id="edit_department" 
                            class="w-full border border-gray-300 bg-gray-50/70 p-2.5 rounded-xl text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition text-gray-800">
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
                    <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Gender <span class="text-rose-500">*</span></label>
                    <select name="gender" id="edit_gender" required 
                            class="w-full border border-gray-300 bg-gray-50/70 p-2.5 rounded-xl text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition text-gray-800">
                        <option value="Male">Male (Mr.)</option>
                        <option value="Female">Female (Ms.)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Role <span class="text-rose-500">*</span></label>
                    <select name="role" id="edit_role" required 
                            class="w-full border border-gray-300 bg-gray-50/70 p-2.5 rounded-xl text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition text-gray-800">
                        <option value="staff">Staff</option>
                        <option value="Head of Department">Head of Department</option>
                        <option value="Financial Controller">Financial Controller</option>
                        <option value="General Manager">General Manager</option>
                        <option value="Cost Control">Cost Control</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">New Password</label>
                    <input type="text" name="password" 
                           placeholder="Leave empty if unchanged" 
                           class="w-full border border-gray-300 bg-gray-50/70 p-2.5 rounded-xl text-xs md:text-sm font-mono focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition">
                    <span class="text-[10px] text-gray-400 mt-1 block">Leave empty if unchanged</span>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeEditModal()" 
                        class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 text-xs font-semibold uppercase tracking-wide transition active:scale-95">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white rounded-xl text-xs font-bold uppercase tracking-wide shadow-md shadow-blue-500/20 transition hover:-translate-y-0.5 active:scale-95">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ===== JAVASCRIPT LOGIC ===== --}}
<script>
function openAddModal() {
    const modal = document.getElementById('addModal');
    if (modal) {
        modal.classList.remove('hidden');
    }
}

function closeAddModal() {
    const modal = document.getElementById('addModal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

function openEditModal(btn) {
    document.getElementById('editForm').action = btn.dataset.url;
    document.getElementById('edit_name').value = btn.dataset.name;
    document.getElementById('edit_username').value = btn.dataset.username;
    document.getElementById('edit_email').value = btn.dataset.email || '';
    document.getElementById('edit_department').value = btn.dataset.department;
    document.getElementById('edit_role').value = btn.dataset.role;
    document.getElementById('edit_gender').value = btn.dataset.gender || 'Male';
    
    const modal = document.getElementById('editModal');
    if (modal) {
        modal.classList.remove('hidden');
    }
}

function closeEditModal() {
    const modal = document.getElementById('editModal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

// Close modals on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAddModal();
        closeEditModal();
    }
});

// Close modals when clicking backdrop
['addModal', 'editModal'].forEach(id => {
    const modal = document.getElementById(id);
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.classList.add('hidden');
            }
        });
    }
});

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