@extends('layouts.app')

@section('content')
    {{-- ===== HERO HEADER ===== --}}
    <div class="bg-gradient-to-r from-gray-800 to-gray-900 rounded-xl p-6 md:p-8 text-white shadow-md mb-6 relative overflow-hidden flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="relative z-10">
            <p class="text-xs uppercase tracking-widest text-gray-400 mb-1">{{ now()->format('d M Y') }}</p>
            <h2 class="text-2xl md:text-3xl font-bold uppercase">Entertainment Request Dashboard</h2>
            <p class="text-sm text-gray-300 mt-2 max-w-xl">
                Welcome back, <strong>{{ auth()->user()->name }}</strong>. <br>
                Submit new applications, track real-time approval progress across each review stage, and manage department entertainment records seamlessly.
            </p>
        </div>
        <div class="shrink-0 z-10 bg-white p-3.5 md:p-4 rounded-2xl shadow-lg border border-gray-100 flex items-center justify-center">
            <img src="{{ asset('img/Logo Hotel Gran Mahakam.png') }}" alt="Hotel Gran Mahakam" class="h-20 md:h-28 w-auto object-contain">
        </div>
    </div>

    {{-- Kartu Ringkasan dengan Ikon --}}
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

    {{-- Filter Bar --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" action="{{ route('entertainment.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            {{-- Search Box --}}
            <div class="md:col-span-4 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                       placeholder="Search doc no, guest, company..." 
                       class="w-full pl-9 pr-3 py-2 bg-white border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-gray-500 transition">
            </div>

            {{-- Department Filter --}}
            <div class="md:col-span-3">
                @if($isGlobalViewer)
                    <select name="department" class="w-full py-2 px-3 bg-white border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-gray-500 transition">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}" {{ ($filters['department'] ?? '') == $dept ? 'selected' : '' }}>
                                {{ $dept }}
                            </option>
                        @endforeach
                    </select>
                @else
                    <div class="relative">
                        <input type="text" value="{{ auth()->user()->department }}" class="w-full py-2 px-3 bg-gray-100 border border-gray-300 rounded-xl text-xs text-gray-600 font-medium cursor-not-allowed pr-8" readonly title="Locked to your department">
                        <input type="hidden" name="department" value="{{ auth()->user()->department }}">
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Status Dropdown Filter --}}
            <div class="md:col-span-3">
                <select name="status" class="w-full py-2 px-3 bg-white border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-gray-500 transition">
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
                @if((!empty($filters['department']) && $isGlobalViewer) || !empty($filters['status']) || !empty($filters['search']))
                    <a href="{{ route('entertainment.index') }}" class="py-2 px-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl text-xs font-semibold transition flex items-center justify-center" title="Reset Filters">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Pengajuan --}}
    <div class="overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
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
                @forelse($requests as $req)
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
                                $color = $colors[$req->status] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $color }}">{{ $req->status }}</span>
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
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500 italic text-sm">
                            No request records match your search criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Navigasi Halaman / Paginasi --}}
    <div class="mt-4">
        {{ $requests->links() }}
    </div>
@endsection