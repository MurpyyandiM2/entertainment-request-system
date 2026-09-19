@extends('layouts.app')

@section('content')
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 uppercase">Entertainment Request Report</h2>
            <p class="text-sm text-gray-500 mt-1">Comprehensive report of all entertainment requests and approval statuses.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('entertainment.index') }}"
               class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-900 text-sm font-semibold">
                ← Back
            </a>
            <form action="{{ route('entertainment.export') }}" method="GET">
                <input type="hidden" name="status" value="{{ $filters['status'] }}">
                <input type="hidden" name="department" value="{{ $filters['department'] }}">
                <input type="hidden" name="start_date" value="{{ $filters['start_date'] }}">
                <input type="hidden" name="end_date" value="{{ $filters['end_date'] }}">
                <button type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm font-semibold flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export Excel
                </button>
            </form>
        </div>
    </div>

    {{-- Kartu Statistik dengan Ikon --}}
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
                <p class="text-3xl font-bold text-orange-600 mt-1">{{ $stats['pending'] }}</p>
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
                <p class="text-3xl font-bold text-green-600 mt-1">{{ $stats['approved'] }}</p>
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
                <p class="text-3xl font-bold text-red-600 mt-1">{{ $stats['rejected'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-red-100 text-red-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Filter Data --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 mb-6">
        <form method="GET" action="{{ route('entertainment.report') }}" class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Status</label>
                <select name="status" class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded text-sm focus:ring-2 focus:ring-gray-500">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ $filters['status'] == $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Department</label>
                @if($isGlobalViewer)
                    <select name="department" class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded text-sm focus:ring-2 focus:ring-gray-500">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}" {{ $filters['department'] == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                        @endforeach
                    </select>
                @else
                    <input type="text" value="{{ $filters['department'] ?? auth()->user()->department }}" class="w-full border border-gray-200 bg-gray-100 p-2.5 rounded text-sm text-gray-600 cursor-not-allowed" readonly>
                    <input type="hidden" name="department" value="{{ $filters['department'] ?? auth()->user()->department }}">
                @endif
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Start Date</label>
                <input type="date" name="start_date" value="{{ $filters['start_date'] }}"
                       class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded text-sm focus:ring-2 focus:ring-gray-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">End Date</label>
                <input type="date" name="end_date" value="{{ $filters['end_date'] }}"
                       class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded text-sm focus:ring-2 focus:ring-gray-500">
            </div>

            <div class="md:col-span-2 flex space-x-2">
                <button type="submit"
                        class="flex-1 px-4 py-2.5 bg-gray-800 text-white rounded hover:bg-gray-900 text-sm font-semibold">
                    Apply Filter
                </button>
                <a href="{{ route('entertainment.report') }}"
                   class="px-4 py-2.5 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 text-sm font-semibold">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel Data --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Document No.</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company / Guest</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created By</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($requests as $req)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-800">{{ $req->request_no }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($req->request_date)->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-sm">
                                <div class="font-semibold text-gray-800">{{ $req->company ?: '-' }}</div>
                                <div class="text-xs text-gray-500">{{ $req->guest_name }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $req->department }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $req->user->name ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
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
                                <span class="px-2.5 py-1 inline-flex text-xs leading-4 font-semibold rounded-full {{ $color }}">
                                    {{ $req->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                <a href="{{ route('entertainment.show', $req->id) }}" class="text-blue-600 hover:text-blue-800 hover:underline">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500 italic">
                                No data matches the selected filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($requests->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
@endsection