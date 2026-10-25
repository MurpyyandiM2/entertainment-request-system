@extends('layouts.app')

@section('content')
    {{-- ===== EXECUTIVE REPORT HEADER & ACTIONS ===== --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 p-6 md:p-8 text-white shadow-xl border border-slate-800/80 mb-6">
        {{-- Luxury Ambient Accents --}}
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:16px_16px] pointer-events-none opacity-40"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-stretch md:justify-between gap-6">
            <div class="max-w-2xl flex flex-col justify-between">
                <div>
                    {{-- Status Pill --}}
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/10 text-xs font-medium text-slate-300 mb-3.5 tracking-wide shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="font-mono">{{ now()->format('l, d M Y') }}</span>
                        <span class="text-slate-500">•</span>
                        <span class="text-amber-300 font-semibold">{{ auth()->user()->department }}</span>
                    </div>

                    <h1 class="text-2xl md:text-3xl font-extrabold uppercase tracking-tight text-white leading-tight">
                        Entertainment Expenditure Report
                    </h1>
                    <p class="text-xs md:text-sm text-slate-300 mt-2 leading-relaxed">
                        Comprehensive audit log, financial reconciliation, and multi-department entertainment breakdown for Hotel Gran Mahakam.
                    </p>
                </div>

                {{-- Export Excel Button (Kaya tombol Management User di Dashboard) --}}
                <div class="mt-5">
                    <form action="{{ route('entertainment.export') }}" method="GET" class="inline-block">
                        <input type="hidden" name="status" value="{{ $filters['status'] }}">
                        <input type="hidden" name="department" value="{{ $filters['department'] }}">
                        <input type="hidden" name="start_date" value="{{ $filters['start_date'] }}">
                        <input type="hidden" name="end_date" value="{{ $filters['end_date'] }}">
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-bold uppercase tracking-wider shadow-lg shadow-emerald-500/25 hover:shadow-emerald-500/40 transition-all duration-150 hover:-translate-y-0.5 active:scale-95 cursor-pointer">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Export Excel (.xlsx)</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Hotel Gran Mahakam Crest Card (Full Section Height) --}}
            <div class="shrink-0 bg-white/95 backdrop-blur-sm p-5 md:p-6 rounded-2xl shadow-xl border border-white/20 flex flex-col items-center justify-center transition-transform hover:scale-[1.01] duration-300 w-full md:w-64 lg:w-72">
                <img src="{{ asset('img/Logo Hotel Gran Mahakam.png') }}" alt="Hotel Gran Mahakam Jakarta" class="h-28 md:h-32 lg:h-36 w-auto max-h-full object-contain">
                <p class="text-[10px] font-extrabold text-slate-800 uppercase tracking-widest mt-2 font-sans text-center">Hotel Gran Mahakam</p>
            </div>
        </div>
    </div>

    {{-- ===== EXECUTIVE METRIC KPI CARDS (5 METRICS) ===== --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3.5 md:gap-4 mb-6">
        {{-- Card 1: Active Pipeline --}}
        <div class="col-span-2 lg:col-span-1 bg-white rounded-2xl border border-slate-200/80 p-4 md:p-5 shadow-xs hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Active Pipeline</span>
                    <span class="text-2xl md:text-3xl font-extrabold font-mono text-slate-900 mt-1 block tabular-nums tracking-tight">{{ $stats['total'] }}</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center shrink-0 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center gap-1.5 text-[11px] text-slate-500 font-medium">
                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                <span>Total records in scope</span>
            </div>
        </div>

        {{-- Card 2: New Request / Pending HOD --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 md:p-5 shadow-xs hover:border-amber-300/80 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Pending HOD</span>
                    <span class="text-2xl md:text-3xl font-extrabold font-mono text-amber-600 mt-1 block tabular-nums tracking-tight">{{ $stats['pending'] }}</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 border border-amber-200/60 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center gap-1.5 text-[11px] text-amber-600 font-medium">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                <span>Awaiting Dept Head</span>
            </div>
        </div>

        {{-- Card 3: Acknowledged / Pending FC --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 md:p-5 shadow-xs hover:border-blue-300/80 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Acknowledged</span>
                    <span class="text-2xl md:text-3xl font-extrabold font-mono text-blue-600 mt-1 block tabular-nums tracking-tight">{{ $stats['acknowledged'] }}</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 border border-blue-200/60 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center gap-1.5 text-[11px] text-blue-600 font-medium">
                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                <span>Pending Financial Controller</span>
            </div>
        </div>

        {{-- Card 4: Approved & Authorized --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 md:p-5 shadow-xs hover:border-emerald-300/80 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Approved & Auth</span>
                    <span class="text-2xl md:text-3xl font-extrabold font-mono text-emerald-600 mt-1 block tabular-nums tracking-tight">{{ $stats['approved'] }}</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center gap-1.5 text-[11px] text-emerald-600 font-medium">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <span>Authorized expenditure</span>
            </div>
        </div>

        {{-- Card 5: Rejected --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 md:p-5 shadow-xs hover:border-rose-300/80 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Rejected</span>
                    <span class="text-2xl md:text-3xl font-extrabold font-mono text-rose-600 mt-1 block tabular-nums tracking-tight">{{ $stats['rejected'] }}</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 border border-rose-200/60 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center gap-1.5 text-[11px] text-rose-600 font-medium">
                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                <span>Declined applications</span>
            </div>
        </div>
    </div>

    {{-- ===== AUDIT FILTER TOOLBAR (SHADCN STYLING) ===== --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 mb-6 shadow-xs">
        <form method="GET" action="{{ route('entertainment.report') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            {{-- Status Filter --}}
            <div class="md:col-span-3">
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Approval Status</label>
                <div class="relative">
                    <select name="status" class="w-full appearance-none pl-3.5 pr-8 py-2.5 bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-medium cursor-pointer">
                        <option value="">All Statuses</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ $filters['status'] == $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Department Filter --}}
            <div class="md:col-span-3">
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Department</label>
                @if($isGlobalViewer)
                    <div class="relative">
                        <select name="department" class="w-full appearance-none pl-3.5 pr-8 py-2.5 bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-medium cursor-pointer">
                            <option value="">All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept }}" {{ $filters['department'] == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                @else
                    <div class="relative">
                        <input type="text" value="{{ auth()->user()->department }}" class="w-full pl-3.5 pr-8 py-2.5 bg-slate-100/80 border border-slate-200 rounded-xl text-xs text-slate-600 font-semibold cursor-not-allowed" readonly title="Locked to your department">
                        <input type="hidden" name="department" value="{{ auth()->user()->department }}">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Date Range Start --}}
            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Start Date</label>
                <input type="date" name="start_date" value="{{ $filters['start_date'] }}"
                       class="w-full px-3 py-2.5 bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-medium">
            </div>

            {{-- Date Range End --}}
            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1.5">End Date</label>
                <input type="date" name="end_date" value="{{ $filters['end_date'] }}"
                       class="w-full px-3 py-2.5 bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-950/10 focus:border-slate-900 transition font-medium">
            </div>

            {{-- Actions --}}
            <div class="md:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 px-4 bg-slate-900 hover:bg-black text-white rounded-xl text-xs font-semibold transition-all duration-150 shadow-xs hover:shadow active:scale-[0.98]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    <span>Filter</span>
                </button>
                @if($filters['status'] || $filters['department'] || $filters['start_date'] || $filters['end_date'])
                    <a href="{{ route('entertainment.report') }}"
                       class="py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition-all duration-150 flex items-center justify-center gap-1 border border-slate-200/60"
                       title="Reset Filters">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- ===== AUDIT REPORT TABLE ===== --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="w-full overflow-x-hidden">
            <table class="w-full table-auto divide-y divide-slate-200/80">
                <thead class="bg-slate-50/75 border-b border-slate-200/80">
                    <tr>
                        <th scope="col" class="px-4 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Document No.</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Date</th>
                        <th scope="col" class="px-4 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Company / Guest</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Department</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Created By</th>
                        <th scope="col" class="px-3 py-3.5 text-center text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-4 py-3.5 text-right text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($requests as $req)
                        <tr class="hover:bg-slate-50/70 transition-colors duration-150">
                            {{-- Document No --}}
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="font-mono text-xs font-semibold text-slate-900 bg-slate-100/90 px-2.5 py-1 rounded-lg border border-slate-200/70 inline-flex items-center gap-1.5 shadow-2xs">
                                    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    {{ $req->request_no }}
                                </span>
                            </td>

                            {{-- Date --}}
                            <td class="px-3 py-3.5 whitespace-nowrap text-xs font-medium text-slate-600 font-mono">
                                {{ \Carbon\Carbon::parse($req->request_date)->format('d M Y') }}
                            </td>

                            {{-- Company / Guest --}}
                            <td class="px-4 py-3.5 text-xs text-slate-700">
                                <div class="font-semibold text-slate-900 leading-snug">{{ $req->company ?: '—' }}</div>
                                <div class="text-[11px] text-slate-500 flex items-center gap-1 mt-0.5 font-normal">
                                    <svg class="w-3 h-3 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span>{{ $req->guest_name }}</span>
                                </div>
                            </td>

                            {{-- Department --}}
                            <td class="px-3 py-3.5 whitespace-nowrap text-xs">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-slate-100 text-slate-700 border border-slate-200/60">
                                    {{ $req->department }}
                                </span>
                            </td>

                            {{-- Created By --}}
                            <td class="px-3 py-3.5 whitespace-nowrap text-xs font-medium text-slate-700">
                                <div class="inline-flex items-center gap-1.5">
                                    <div class="w-5 h-5 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center text-[10px] font-bold uppercase shrink-0">
                                        {{ substr($req->user->name ?? 'U', 0, 1) }}
                                    </div>
                                    <span>{{ $req->user->name ?? '—' }}</span>
                                </div>
                            </td>

                            {{-- Status Badge --}}
                            <td class="px-3 py-3.5 whitespace-nowrap text-center">
                                @if($req->status === 'Pending')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/70 shadow-2xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Pending
                                    </span>
                                @elseif($req->status === 'Acknowledged')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/70 shadow-2xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        Acknowledged
                                    </span>
                                @elseif($req->status === 'Approved')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70 shadow-2xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Approved
                                    </span>
                                @elseif($req->status === 'Authorized')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200/70 shadow-2xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                        Authorized
                                    </span>
                                @elseif($req->status === 'Rejected')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200/70 shadow-2xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Rejected
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                        {{ $req->status }}
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-4 py-3.5 whitespace-nowrap text-right text-xs font-medium">
                                <a href="{{ route('entertainment.show', $req->id) }}" 
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors duration-150 border border-slate-200/60"
                                   title="View details">
                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span>Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 mx-auto flex items-center justify-center mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <h3 class="text-sm font-semibold text-slate-800">No report records found</h3>
                                <p class="text-xs text-slate-500 max-w-sm mx-auto mt-1">
                                    No requests matched the specified date range and department filters.
                                </p>
                                @if($filters['status'] || $filters['department'] || $filters['start_date'] || $filters['end_date'])
                                    <div class="mt-3">
                                        <a href="{{ route('entertainment.report') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-900 hover:text-black underline">
                                            Reset all filters
                                        </a>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ===== PAGINATION & SHOWING (RIGHT ALIGNED) ===== --}}
    @if($requests->total() > 0)
        <div class="mt-5 flex items-center justify-end gap-3 text-xs text-slate-500 px-1">
            <span class="text-xs text-slate-500 font-medium">
                Showing <span class="font-semibold text-slate-800">{{ $requests->firstItem() }}–{{ $requests->lastItem() }}</span> of <span class="font-semibold text-slate-800">{{ $requests->total() }}</span>
            </span>

            @if($requests->hasPages())
                <div class="inline-flex items-center gap-1 ml-2">
                    {{-- Previous Page Link --}}
                    @if ($requests->onFirstPage())
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200/80 bg-slate-50 text-slate-400 cursor-not-allowed text-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </span>
                    @else
                        <a href="{{ $requests->previousPageUrl() }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition-colors shadow-2xs text-xs" title="Previous Page">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach ($requests->getUrlRange(1, $requests->lastPage()) as $page => $url)
                        @if ($page == $requests->currentPage())
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-900 text-white font-semibold text-xs shadow-xs">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 hover:text-slate-900 font-medium text-xs transition-colors">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($requests->hasMorePages())
                        <a href="{{ $requests->nextPageUrl() }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 hover:text-slate-900 transition-colors shadow-2xs text-xs" title="Next Page">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @else
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200/80 bg-slate-50 text-slate-400 cursor-not-allowed text-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                    @endif
                </div>
            @endif
        </div>
    @endif
@endsection