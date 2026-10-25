@extends('layouts.app')

@section('content')
    {{-- ===== HERO HEADER ===== --}}
    <div class="bg-gradient-to-br from-slate-950 via-gray-900 to-slate-900 rounded-2xl p-6 md:p-8 text-white shadow-xl mb-6 relative overflow-hidden border border-white/10 ring-1 ring-white/5 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        {{-- Subtle ambient glow accents --}}
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/10 text-xs font-medium text-gray-300 mb-3 tracking-wide">
                <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                <span>{{ now()->format('l, d M Y') }}</span>
                <span class="text-gray-500">•</span>
                <span class="text-gray-200">System Administration</span>
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold uppercase tracking-tight text-white leading-tight">
                Admin Control Dashboard
            </h1>
            <p class="text-sm text-slate-300 mt-2 leading-relaxed">
                Welcome back, <strong class="text-white font-semibold">{{ auth()->user()->name }}</strong>. Monitor hotel-wide entertainment expenditure, manage multi-tier approvals, configure system users, and audit records across Hotel Gran Mahakam.
            </p>
        </div>
        <div class="shrink-0 z-10 bg-white p-4 rounded-2xl shadow-xl border border-gray-100 flex items-center justify-center transition-transform hover:scale-[1.02]">
            <img src="{{ asset('img/Logo Hotel Gran Mahakam.png') }}" alt="Hotel Gran Mahakam Jakarta" class="h-20 md:h-24 w-auto object-contain">
        </div>
    </div>

    {{-- ===== KARTU RINGKASAN METRIK (5 CARDS) ===== --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3.5 md:gap-4 mb-6">
        {{-- Active Request (Spans full width on 2-col mobile, 1 col on desktop) --}}
        <div class="col-span-2 lg:col-span-1 bg-white rounded-2xl shadow-xs border border-gray-200/80 p-4 md:p-5 flex items-start justify-between hover:border-gray-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5">
            <div>
                <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Active Request</p>
                <p class="text-3xl font-extrabold text-gray-900 mt-1 tabular-nums tracking-tight">{{ $stats['total'] }}</p>
                <p class="text-[11px] text-gray-400 mt-1.5 flex items-center gap-1 font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                    Total in pipeline
                </p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-slate-900 text-white flex items-center justify-center shrink-0 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>

        {{-- New Request --}}
        <div class="bg-white rounded-2xl shadow-xs border border-gray-200/80 p-4 md:p-5 flex items-start justify-between hover:border-gray-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5">
            <div>
                <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">New Request</p>
                <p class="text-3xl font-extrabold text-amber-600 mt-1 tabular-nums tracking-tight">{{ $stats['menunggu'] }}</p>
                <p class="text-[11px] text-amber-600 mt-1.5 flex items-center gap-1 font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    Pending HOD
                </p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- Acknowledged Request --}}
        <div class="bg-white rounded-2xl shadow-xs border border-gray-200/80 p-4 md:p-5 flex items-start justify-between hover:border-gray-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5">
            <div>
                <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Acknowledged</p>
                <p class="text-3xl font-extrabold text-blue-600 mt-1 tabular-nums tracking-tight">{{ $stats['acknowledged'] }}</p>
                <p class="text-[11px] text-blue-600 mt-1.5 flex items-center gap-1 font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                    Pending FC
                </p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
        </div>

        {{-- Approved & Authorize --}}
        <div class="bg-white rounded-2xl shadow-xs border border-gray-200/80 p-4 md:p-5 flex items-start justify-between hover:border-gray-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5">
            <div>
                <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Approved & Auth</p>
                <p class="text-3xl font-extrabold text-emerald-600 mt-1 tabular-nums tracking-tight">{{ $stats['disetujui'] }}</p>
                <p class="text-[11px] text-emerald-600 mt-1.5 flex items-center gap-1 font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Disetujui
                </p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- Rejected --}}
        <div class="bg-white rounded-2xl shadow-xs border border-gray-200/80 p-4 md:p-5 flex items-start justify-between hover:border-gray-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5">
            <div>
                <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Rejected</p>
                <p class="text-3xl font-extrabold text-rose-600 mt-1 tabular-nums tracking-tight">{{ $stats['ditolak'] }}</p>
                <p class="text-[11px] text-rose-600 mt-1.5 flex items-center gap-1 font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    Declined
                </p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 border border-rose-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- ===== USER MANAGEMENT BANNER (POLISHED) ===== --}}
    <div class="mb-6">
        <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-2xl p-6 shadow-md text-white flex flex-col md:flex-row items-center justify-between gap-6 border border-indigo-900/40 relative overflow-hidden ring-1 ring-white/5">
            <div class="absolute -right-8 -bottom-8 w-48 h-48 bg-indigo-500/10 rounded-full blur-2xl pointer-events-none"></div>
            
            <div class="flex items-center space-x-5 relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 flex items-center justify-center text-indigo-300 shadow-inner shrink-0">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center space-x-3">
                        <h2 class="text-lg font-bold tracking-tight uppercase">User Access & Permissions</h2>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-indigo-500/30 text-indigo-200 border border-indigo-400/30 tabular-nums">
                            {{ $stats['users'] }} Active Accounts
                        </span>
                    </div>
                    <p class="text-xs text-gray-300 mt-1 max-w-xl leading-relaxed">
                        Create user profiles, assign departmental access, assign approval tier roles, and manage system security settings.
                    </p>
                </div>
            </div>

            <div class="relative z-10 shrink-0 w-full md:w-auto">
                <a href="{{ route('admin.users') }}"
                   class="inline-flex items-center justify-center w-full md:w-auto px-5 py-3 bg-white text-gray-900 hover:bg-gray-100 rounded-xl font-semibold text-xs tracking-wide transition shadow-sm hover:shadow hover:-translate-y-0.5">
                    <span>Manage User Accounts</span>
                    <svg class="w-4 h-4 ml-1.5 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    {{-- ===== ALL REQUESTS DIRECTORY & FILTER BAR ===== --}}
    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/80 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider flex items-center space-x-2">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>System-Wide Entertainment Requests</span>
                </h3>
                <p class="text-[11px] text-gray-500 mt-0.5">Filter across all departments, review approval workflow steps, or modify pending records.</p>
            </div>
            <span class="text-[11px] font-semibold text-gray-600 bg-gray-100/80 px-2.5 py-1 rounded-lg border border-gray-200/70 tabular-nums">
                Page {{ $recentRequests->currentPage() }} of {{ $recentRequests->lastPage() }} • {{ $recentRequests->total() }} records
            </span>
        </div>

        {{-- Filter Bar --}}
        <div class="p-4 bg-slate-50/60 border-b border-gray-200/80">
            <form method="GET" action="{{ route('admin.dashboard') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                {{-- Search Box --}}
                <div class="md:col-span-4 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                           placeholder="Search document no, guest, company..." 
                           class="w-full pl-10 pr-3.5 py-2.5 bg-white border border-gray-200 rounded-xl text-xs text-gray-800 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-900 transition font-medium">
                </div>

                {{-- Department Dropdown Filter --}}
                <div class="md:col-span-3">
                    <div class="relative">
                        <select name="department" class="w-full appearance-none pl-3.5 pr-8 py-2.5 bg-white border border-gray-200 rounded-xl text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-900 transition font-medium cursor-pointer">
                            <option value="">All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept }}" {{ ($filters['department'] ?? '') == $dept ? 'selected' : '' }}>
                                    {{ $dept }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Status Dropdown Filter --}}
                <div class="md:col-span-3">
                    <div class="relative">
                        <select name="status" class="w-full appearance-none pl-3.5 pr-8 py-2.5 bg-white border border-gray-200 rounded-xl text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-900 transition font-medium cursor-pointer">
                            <option value="">All Statuses</option>
                            @foreach($statuses as $status)
                                <option value="{{ $status }}" {{ ($filters['status'] ?? '') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="md:col-span-2 flex items-center gap-2">
                    <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 px-4 bg-gray-900 hover:bg-black text-white rounded-xl text-xs font-semibold transition shadow-xs hover:shadow">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        <span>Filter</span>
                    </button>
                    @if(!empty($filters['department']) || !empty($filters['status']) || !empty($filters['search']))
                        <a href="{{ route('admin.dashboard') }}" class="py-2.5 px-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl text-xs font-semibold transition flex items-center justify-center gap-1" title="Reset Filters">
                            <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <span>Reset</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-gray-200/80 table-auto">
                <thead class="bg-slate-50/80 border-b border-gray-200/80">
                    <tr>
                        <th scope="col" class="px-4 py-3.5 text-left text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Document No.</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                        <th scope="col" class="px-4 py-3.5 text-left text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Company / Guest</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Department</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Created By</th>
                        <th scope="col" class="px-3 py-3.5 text-center text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-4 py-3.5 text-right text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($recentRequests as $req)
                        <tr class="hover:bg-slate-50/70 transition-colors duration-150">
                            {{-- Document No --}}
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="font-mono text-xs font-semibold text-gray-900 bg-gray-100/90 px-2.5 py-1 rounded-lg border border-gray-200/70 inline-flex items-center gap-1.5">
                                    <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $req->request_no }}
                                </span>
                            </td>

                            {{-- Date --}}
                            <td class="px-3 py-3.5 whitespace-nowrap text-xs font-medium text-gray-600 tabular-nums">
                                {{ \Carbon\Carbon::parse($req->request_date)->format('d M Y') }}
                            </td>

                            {{-- Company / Guest --}}
                            <td class="px-4 py-3.5 text-xs text-gray-700">
                                <div class="font-semibold text-gray-900 leading-snug">{{ $req->company ?: '—' }}</div>
                                <div class="text-[11px] text-gray-500 flex items-center gap-1 mt-0.5 font-normal">
                                    <svg class="w-3 h-3 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span>{{ $req->guest_name }}</span>
                                </div>
                            </td>

                            {{-- Department --}}
                            <td class="px-3 py-3.5 whitespace-nowrap text-xs">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-gray-100 text-gray-700 border border-gray-200/60">
                                    {{ $req->department }}
                                </span>
                            </td>

                            {{-- Created By --}}
                            <td class="px-3 py-3.5 whitespace-nowrap text-xs font-medium text-gray-700">
                                {{ $req->user->name ?? '—' }}
                            </td>

                            {{-- Status with Dot Indicator --}}
                            <td class="px-3 py-3.5 whitespace-nowrap text-center">
                                @if($req->status === 'Pending')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/70">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Pending
                                    </span>
                                @elseif($req->status === 'Acknowledged')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/70">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        Acknowledged
                                    </span>
                                @elseif($req->status === 'Approved')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Approved
                                    </span>
                                @elseif($req->status === 'Authorized')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200/70">
                                        <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                        Authorized
                                    </span>
                                @elseif($req->status === 'Rejected')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200/70">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Rejected
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                        {{ $req->status }}
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-4 py-3.5 whitespace-nowrap text-right text-xs font-medium">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('entertainment.show', $req->id) }}" 
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors duration-150"
                                       title="View details">
                                        <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <span>Detail</span>
                                    </a>
                                    
                                    <a href="{{ route('entertainment.edit', $req->id) }}" 
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200/60 rounded-lg transition-colors duration-150"
                                       title="Edit request">
                                        <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                        <span>Edit</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="w-12 h-12 rounded-2xl bg-gray-100 text-gray-400 mx-auto flex items-center justify-center mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <h3 class="text-sm font-semibold text-gray-800">No request records found</h3>
                                <p class="text-xs text-gray-500 max-w-sm mx-auto mt-1">
                                    No records match the active administrative filter criteria.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($recentRequests->hasPages())
            <div class="px-5 py-3.5 border-t border-gray-100 bg-slate-50/50">
                {{ $recentRequests->links() }}
            </div>
        @endif
    </div>
@endsection