@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- ===== FLASH ALERTS ===== --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200/80 text-emerald-800 px-4 py-3 rounded-2xl text-xs font-medium flex items-center gap-2.5 shadow-2xs">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200/80 text-rose-800 px-4 py-3 rounded-2xl text-xs font-medium flex items-center gap-2.5 shadow-2xs">
            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- ===== HEADER CARD ===== --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 md:p-6 rounded-3xl shadow-xs border border-slate-200/80">
        <div>
            <div class="inline-flex items-center gap-2 text-xs text-slate-500 mb-2 font-medium">
                <a href="{{ route('entertainment.index') }}" class="hover:text-slate-900 transition flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <span class="text-slate-400">/</span>
                <span class="text-slate-900 font-semibold">Request Details</span>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-xl md:text-2xl font-extrabold text-slate-900 font-mono tracking-tight uppercase">
                    {{ $item->request_no }}
                </h1>

                {{-- Status Pill with Indicator --}}
                @if($item->status === 'Pending')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/70 shadow-2xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                        Pending Review
                    </span>
                @elseif($item->status === 'Acknowledged')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/70 shadow-2xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                        Acknowledged
                    </span>
                @elseif($item->status === 'Approved')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70 shadow-2xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Approved
                    </span>
                @elseif($item->status === 'Authorized')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200/70 shadow-2xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                        Authorized
                    </span>
                @elseif($item->status === 'Rejected')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200/70 shadow-2xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                        Rejected
                    </span>
                @endif
            </div>
            <p class="text-xs text-slate-400 mt-1.5 font-medium">Submitted on {{ \Carbon\Carbon::parse($item->request_date)->format('l, d F Y') }}</p>
        </div>

        {{-- Quick Header Actions --}}
        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('entertainment.cetak', $item->id) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200/60 transition-all shadow-xs hover:-translate-y-0.5">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Print PDF</span>
            </a>

            @php
                $canApprove = in_array($item->status, ['Pending', 'Acknowledged', 'Approved'])
                    && (auth()->user()->role === $requiredRole || $isAdmin);
            @endphp

            @if($isAdmin || ($item->status == 'Pending' && $item->user_id == auth()->id()))
                <a href="{{ route('entertainment.edit', $item->id) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200/60 transition-all shadow-xs hover:-translate-y-0.5">
                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    <span>Edit</span>
                </a>
            @endif
        </div>
    </div>

    {{-- ===== MAIN SPECIFICATIONS CARD ===== --}}
    <div class="bg-white rounded-3xl shadow-xs border border-slate-200/80 p-6 md:p-8 space-y-8">
        {{-- Two-Column Specifications --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Column 1: Event Information --}}
            <div>
                <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Event Information</h2>
                </div>
                <dl class="space-y-3 text-xs">
                    <div class="flex justify-between py-1.5 border-b border-slate-50">
                        <dt class="text-slate-500 font-medium">Company / Client</dt>
                        <dd class="font-semibold text-slate-900 text-right">{{ $item->company ?: '—' }}</dd>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-50">
                        <dt class="text-slate-500 font-medium">Guest Name</dt>
                        <dd class="font-semibold text-slate-900 text-right">{{ $item->guest_name }}</dd>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-50">
                        <dt class="text-slate-500 font-medium">Department</dt>
                        <dd class="font-semibold text-slate-900 text-right">
                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium border border-slate-200/60">
                                {{ $item->department }}
                            </span>
                        </dd>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-50">
                        <dt class="text-slate-500 font-medium">No. of Person</dt>
                        <dd class="font-semibold text-slate-900 text-right font-mono">{{ $item->no_person }} Persons</dd>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-50">
                        <dt class="text-slate-500 font-medium">Entertainer / Host</dt>
                        <dd class="font-semibold text-slate-900 text-right">{{ $item->entertainer ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-50">
                        <dt class="text-slate-500 font-medium">Place / Location</dt>
                        <dd class="font-semibold text-slate-900 text-right">{{ $item->place }}</dd>
                    </div>
                    <div class="flex justify-between py-1.5">
                        <dt class="text-slate-500 font-medium">Date & Time</dt>
                        <dd class="font-semibold text-slate-900 text-right font-mono">
                            {{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}
                            @if($item->time) • {{ \Carbon\Carbon::parse($item->time)->format('H:i') }} WIB @endif
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Column 2: Revenue & Financial Info --}}
            <div>
                <div class="flex items-center gap-2 pb-3 mb-4 border-b border-slate-100">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Revenue & Financial Justification</h2>
                </div>
                <dl class="space-y-3 text-xs">
                    <div class="flex justify-between py-2 border-b border-slate-100 bg-slate-50/70 px-3.5 rounded-xl">
                        <dt class="text-slate-600 font-medium">Expected Revenue</dt>
                        <dd class="font-bold text-slate-900 text-right font-mono">Rp {{ number_format($item->expected_revenue ?? 0, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100 bg-slate-50/70 px-3.5 rounded-xl">
                        <dt class="text-slate-600 font-medium">YTD Revenue</dt>
                        <dd class="font-bold text-slate-900 text-right font-mono">Rp {{ number_format($item->ytd_revenue ?? 0, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between py-2 bg-slate-50/70 px-3.5 rounded-xl">
                        <dt class="text-slate-600 font-medium">Last Year Revenue</dt>
                        <dd class="font-bold text-slate-900 text-right font-mono">Rp {{ number_format($item->last_year_revenue ?? 0, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Details: Purpose & Items Order --}}
        <div class="pt-6 border-t border-slate-100 space-y-4">
            <div>
                <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Purpose of Entertainment</h3>
                <div class="p-4 bg-slate-50/70 border border-slate-200/70 rounded-2xl text-xs text-slate-800 leading-relaxed whitespace-pre-line font-medium">
                    {{ $item->purpose }}
                </div>
            </div>

            @if($item->items_order)
                <div>
                    <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Items Order</h3>
                    <div class="p-4 bg-slate-50/70 border border-slate-200/70 rounded-2xl text-xs text-slate-800 leading-relaxed whitespace-pre-line font-medium">
                        {{ $item->items_order }}
                    </div>
                </div>
            @endif
        </div>

        {{-- Approval Workflow Timeline --}}
        @php
            $submitterName = $item->prepared_by_user->name ?? $item->user->name ?? 'Staff';

            $hodUser = $item->acknowledged_by_user 
                ?? \App\Models\User::where('role', 'Head of Department')
                    ->where('department', $item->department)
                    ->first() 
                ?? \App\Models\User::where('role', 'Head of Department')->first();
            $hodName = $hodUser->name ?? 'Head of Department';

            $fcUser = $item->approved_by_user 
                ?? \App\Models\User::where('role', 'Financial Controller')->first();
            $fcName = $fcUser->name ?? 'Financial Controller';

            $gmName = 'General Manager';

            $hodActed = $item->acknowledged_at || ($item->status === 'Rejected' && !$item->acknowledged_at);
            $fcActed  = $item->approved_at || ($item->status === 'Rejected' && $item->acknowledged_at && !$item->approved_at);
            $gmActed  = $item->authorized_at || ($item->status === 'Rejected' && $item->approved_at && !$item->authorized_at);
        @endphp

        <div class="pt-6 border-t border-slate-100">
            <div class="flex items-center gap-2 mb-4">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Multi-Tier Approval Workflow</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                {{-- Step 1: Submission --}}
                <div class="bg-slate-50/70 border border-slate-200/80 rounded-2xl p-4 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">
                            <span>1. Submission</span>
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        </div>
                        <p class="text-xs font-bold text-emerald-700 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Created</span>
                        </p>
                        <p class="text-xs font-semibold text-slate-900 mt-2 truncate">{{ $submitterName }}</p>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-2 font-mono">
                        {{ \Carbon\Carbon::parse($item->created_at ?? $item->request_date)->format('d M Y H:i') }} WIB
                    </p>
                </div>

                {{-- Step 2: HOD --}}
                <div class="bg-slate-50/70 border border-slate-200/80 rounded-2xl p-4 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">
                            <span>2. Head of Dept</span>
                            @if($item->acknowledged_at)
                                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                            @elseif($item->status === 'Rejected' && !$item->acknowledged_at)
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            @else
                                <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                            @endif
                        </div>
                        @if($item->acknowledged_at)
                            <p class="text-xs font-bold text-blue-700 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Acknowledged</span>
                            </p>
                        @elseif($item->status === 'Rejected' && !$item->acknowledged_at)
                            <p class="text-xs font-bold text-rose-700 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                <span>Rejected by HOD</span>
                            </p>
                        @else
                            <p class="text-xs font-bold text-amber-600 flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                <span>Pending Review</span>
                            </p>
                        @endif

                        @if($hodActed)
                            <p class="text-xs font-semibold text-slate-900 mt-2 truncate">{{ $hodName }}</p>
                        @else
                            <p class="text-xs text-slate-400 mt-2 truncate">{{ $hodName }}</p>
                        @endif
                    </div>
                    @if($item->acknowledged_at)
                        <p class="text-[11px] text-slate-400 mt-2 font-mono">
                            {{ \Carbon\Carbon::parse($item->acknowledged_at)->format('d M Y H:i') }} WIB
                        </p>
                    @endif
                </div>

                {{-- Step 3: Finance Controller --}}
                <div class="bg-slate-50/70 border border-slate-200/80 rounded-2xl p-4 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">
                            <span>3. Finance Controller</span>
                            @if($item->approved_at)
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            @elseif($item->status === 'Rejected' && $item->acknowledged_at && !$item->approved_at)
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            @else
                                <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                            @endif
                        </div>
                        @if($item->approved_at)
                            <p class="text-xs font-bold text-emerald-700 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Approved</span>
                            </p>
                        @elseif($item->status === 'Rejected' && $item->acknowledged_at && !$item->approved_at)
                            <p class="text-xs font-bold text-rose-700 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                <span>Rejected by FC</span>
                            </p>
                        @else
                            <p class="text-xs font-medium text-slate-400">Waiting Stage 2</p>
                        @endif

                        @if($fcActed)
                            <p class="text-xs font-semibold text-slate-900 mt-2 truncate">{{ $fcName }}</p>
                        @else
                            <p class="text-xs text-slate-400 mt-2 truncate">{{ $fcName }}</p>
                        @endif
                    </div>
                    @if($item->approved_at)
                        <p class="text-[11px] text-slate-400 mt-2 font-mono">
                            {{ \Carbon\Carbon::parse($item->approved_at)->format('d M Y H:i') }} WIB
                        </p>
                    @endif
                </div>

                {{-- Step 4: General Manager --}}
                <div class="bg-slate-50/70 border border-slate-200/80 rounded-2xl p-4 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">
                            <span>4. General Manager</span>
                            @if($item->authorized_at)
                                <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                            @elseif($item->status === 'Rejected' && $item->approved_at && !$item->authorized_at)
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            @else
                                <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                            @endif
                        </div>
                        @if($item->authorized_at)
                            <p class="text-xs font-bold text-purple-700 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Authorized</span>
                            </p>
                        @elseif($item->status === 'Rejected' && $item->approved_at && !$item->authorized_at)
                            <p class="text-xs font-bold text-rose-700 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                <span>Rejected by GM</span>
                            </p>
                        @else
                            <p class="text-xs font-medium text-slate-400">Final Stage</p>
                        @endif

                        @if($gmActed)
                            <p class="text-xs font-semibold text-slate-900 mt-2 truncate">{{ $gmName }}</p>
                        @else
                            <p class="text-xs text-slate-400 mt-2 truncate">{{ $gmName }}</p>
                        @endif
                    </div>
                    @if($item->authorized_at)
                        <p class="text-[11px] text-slate-400 mt-2 font-mono">
                            {{ \Carbon\Carbon::parse($item->authorized_at)->format('d M Y H:i') }} WIB
                        </p>
                    @endif
                </div>
            </div>

            {{-- Rejection Reason Alert --}}
            @if($item->status === 'Rejected' && $item->rejection_reason)
                <div class="mt-4 bg-rose-50 border border-rose-200/80 p-4 rounded-2xl flex items-start gap-3">
                    <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div>
                        <h4 class="text-xs font-bold text-rose-900 uppercase tracking-wider">Rejection Reason</h4>
                        <p class="text-xs text-rose-700 mt-0.5 leading-relaxed">{{ $item->rejection_reason }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Bottom Review Actions --}}
    @if($canApprove)
        <div class="bg-white p-4 md:p-5 rounded-3xl shadow-xs border border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
            <div class="text-xs text-slate-500 font-medium">
                Action required as <strong class="text-slate-900 font-semibold">{{ auth()->user()->role }}</strong>
            </div>
            <div class="flex items-center gap-2.5">
                <button type="button"
                        onclick="document.getElementById('rejectModal').classList.remove('hidden')"
                        class="px-5 py-2.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition-all flex items-center gap-1.5 shadow-xs hover:-translate-y-0.5">
                    <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    <span>Reject Request</span>
                </button>
                <form action="{{ route('entertainment.approve', $item->id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold transition-all flex items-center gap-1.5 shadow-xs hover:shadow active:scale-[0.98]">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Approve Request</span>
                    </button>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal Reject Form --}}
    <div id="rejectModal" class="hidden fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-md p-6 animate-in fade-in zoom-in duration-150">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100">
                <div class="flex items-center gap-2 text-rose-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-tight">Reject Entertainment Request</h3>
                </div>
                <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <p class="text-xs text-slate-500 mb-4">Please state the explicit reason for declining application <strong class="text-slate-800">{{ $item->request_no }}</strong>.</p>

            <form action="{{ route('entertainment.reject', $item->id) }}" method="POST" class="space-y-4">
                @csrf
                <textarea name="rejection_reason" rows="4" required minlength="10"
                          placeholder="Provide justification for rejection (minimum 10 characters)..."
                          class="w-full bg-slate-50/70 hover:bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition font-medium p-3"></textarea>
                <div class="flex justify-end gap-2.5 pt-2">
                    <button type="button"
                            onclick="document.getElementById('rejectModal').classList.add('hidden')"
                            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl transition shadow-xs">
                        Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection