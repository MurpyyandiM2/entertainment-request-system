@extends('layouts.app')

@section('content')
    {{-- ===== HERO HEADER ===== --}}
    <div class="bg-gradient-to-r from-gray-800 to-gray-900 rounded-xl p-6 md:p-8 text-white shadow-md mb-6 relative overflow-hidden flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="relative z-10">
            <p class="text-xs uppercase tracking-widest text-gray-400 mb-1">{{ now()->format('d M Y') }}</p>
            <h2 class="text-2xl md:text-3xl font-bold uppercase">Admin Dashboard</h2>
            <p class="text-sm text-gray-300 mt-2 max-w-xl">
                Welcome back, <strong>{{ auth()->user()->name }}</strong>. <br>Monitor department submissions, oversee multi-tier approval workflows, and manage user access permissions across the Hotel Gran Mahakam Entertainment Request System.
            </p>
        </div>
        <div class="shrink-0 z-10 bg-white p-3.5 md:p-4 rounded-2xl shadow-lg border border-gray-100 flex items-center justify-center">
            <img src="{{ asset('img/Logo Hotel Gran Mahakam.png') }}" alt="Hotel Gran Mahakam" class="h-20 md:h-28 w-auto object-contain">
        </div>
    </div>

    {{-- ===== KARTU STATISTIK ===== --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        {{-- Active Request --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Active Request</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total'] }}</p>
                <p class="text-xs text-gray-400 mt-1">In progress</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-gray-800 text-white flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>

        {{-- New Request --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">New Request</p>
                <p class="text-3xl font-bold text-orange-600 mt-1">{{ $stats['menunggu'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- Acknowledged Request --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Acknowledged</p>
                <p class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['acknowledged'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
        </div>

        {{-- Approved --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Approved & Authorize</p>
                <p class="text-3xl font-bold text-green-600 mt-1">{{ $stats['disetujui'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- Rejected --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Rejected</p>
                <p class="text-3xl font-bold text-red-600 mt-1">{{ $stats['ditolak'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-red-100 text-red-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- ===== MANAGEMENT USER CARD (ATTRACTIVE & MODERN) ===== --}}
    <div class="mb-6">
        <div class="bg-gradient-to-r from-blue-900 via-indigo-900 to-gray-900 rounded-2xl p-6 shadow-md text-white flex flex-col md:flex-row items-center justify-between gap-6 border border-blue-800/40 relative overflow-hidden">
            <div class="absolute -right-8 -bottom-8 w-48 h-48 bg-blue-500/10 rounded-full blur-2xl pointer-events-none"></div>
            
            <div class="flex items-center space-x-5 relative z-10">
                <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-blue-300 shadow-inner">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center space-x-3">
                        <h3 class="text-xl font-bold tracking-wide uppercase">User Management</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-500/30 text-blue-200 border border-blue-400/30">
                            {{ $stats['users'] }} Accounts
                        </span>
                    </div>
                    <p class="text-sm text-gray-300 mt-1 max-w-xl">
                        Add new users, modify profile information, configure roles & departments, reset passwords, or manage access permissions.
                    </p>
                </div>
            </div>

            <div class="relative z-10 shrink-0 w-full md:w-auto">
                <a href="{{ route('admin.users') }}"
                   class="inline-flex items-center justify-center w-full md:w-auto px-6 py-3.5 bg-white text-gray-900 hover:bg-gray-100 rounded-xl font-bold text-sm tracking-wide transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                    <span>Manage Users</span>
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    {{-- ===== RECENT REQUESTS & FILTER BAR ===== --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200/80 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
            <div>
                <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider flex items-center space-x-2">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Recent Requests Directory</span>
                </h3>
                <p class="text-xs text-gray-500 mt-0.5">Filter by department, status, or search documents across Hotel Gran Mahakam</p>
            </div>
            <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-3 py-1.5 rounded-lg border border-gray-200">
                Page {{ $recentRequests->currentPage() }} of {{ $recentRequests->lastPage() }} &bull; {{ $recentRequests->total() }} records
            </span>
        </div>

        {{-- Filter Form --}}
        <div class="p-4 bg-gray-50/70 border-b border-gray-200/80">
            <form method="GET" action="{{ route('admin.dashboard') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                {{-- Search Box --}}
                <div class="md:col-span-4 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                           placeholder="Search doc no, guest, company..." 
                           class="w-full pl-9 pr-3 py-2 bg-white border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 transition">
                </div>

                {{-- Department Dropdown Filter --}}
                <div class="md:col-span-3">
                    <select name="department" class="w-full py-2 px-3 bg-white border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 transition">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}" {{ ($filters['department'] ?? '') == $dept ? 'selected' : '' }}>
                                {{ $dept }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status Dropdown Filter --}}
                <div class="md:col-span-3">
                    <select name="status" class="w-full py-2 px-3 bg-white border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 transition">
                        <option value="">All Statuses</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ ($filters['status'] ?? '') == $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Action Buttons --}}
                <div class="md:col-span-2 flex space-x-2">
                    <button type="submit" class="flex-1 py-2 px-3 bg-gray-800 hover:bg-gray-900 text-white rounded-xl text-xs font-bold transition shadow-sm">
                        Filter
                    </button>
                    @if(!empty($filters['department']) || !empty($filters['status']) || !empty($filters['search']))
                        <a href="{{ route('admin.dashboard') }}" class="py-2 px-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl text-xs font-semibold transition" title="Reset Filters">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50/80">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Document No.</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company / Guest</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created By</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentRequests as $req)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-semibold text-gray-800">{{ $req->request_no }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($req->request_date)->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                <div class="font-semibold">{{ $req->company ?: '-' }}</div>
                                <div class="text-xs text-gray-500">{{ $req->guest_name }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $req->department }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                {{ $req->user->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @php
                                    $colors = [
                                        'Pending'      => 'bg-amber-100 text-amber-800',
                                        'Acknowledged' => 'bg-blue-100 text-blue-800',
                                        'Approved'     => 'bg-green-100 text-green-800',
                                        'Authorized'   => 'bg-purple-100 text-purple-800',
                                        'Rejected'     => 'bg-red-100 text-red-800',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 inline-flex text-xs leading-4 font-semibold rounded-full {{ $colors[$req->status] ?? 'bg-gray-100 text-gray-800' }}">{{ $req->status }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center text-sm font-medium">
                                <a href="{{ route('entertainment.show', $req->id) }}" class="text-blue-600 hover:text-blue-800 hover:underline">Detail</a>
                                @if($req->status == 'Pending')
                                    <span class="text-gray-300">|</span>
                                    <a href="{{ route('entertainment.edit', $req->id) }}" class="text-amber-600 hover:text-amber-800 hover:underline">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500 italic">No request records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($recentRequests->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                {{ $recentRequests->links() }}
            </div>
        @endif
    </div>
@endsection