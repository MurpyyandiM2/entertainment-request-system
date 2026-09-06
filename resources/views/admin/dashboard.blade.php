@extends('layouts.app')

@section('content')
    {{-- ===== HERO HEADER ===== --}}
    <div class="bg-gradient-to-r from-gray-800 to-gray-900 rounded-xl p-6 md:p-8 text-white shadow-md mb-6 relative overflow-hidden flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="relative z-10">
            <p class="text-xs uppercase tracking-widest text-gray-400 mb-1">{{ now()->format('d M Y') }}</p>
            <h2 class="text-2xl md:text-3xl font-bold uppercase">Admin Dashboard</h2>
            <p class="text-sm text-gray-300 mt-2 max-w-xl">
                Selamat datang, <strong>{{ auth()->user()->name }}</strong>. <br>Pantau seluruh pengajuan, kelola user,
                dan kendalikan sistem Entertainment Request dari satu tempat.
            </p>
        </div>
        <div class="shrink-0 z-10 bg-white p-3.5 md:p-4 rounded-2xl shadow-lg border border-gray-100 flex items-center justify-center">
            <img src="{{ asset('img/Logo Hotel Gran Mahakam.png') }}" alt="Hotel Gran Mahakam" class="h-20 md:h-28 w-auto object-contain">
        </div>
    </div>

    {{-- ===== KARTU STATISTIK ===== --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        {{-- Total Pengajuan --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Pengajuan</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total'] }}</p>
                <p class="text-xs text-gray-400 mt-1">Seluruh pengajuan</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-gray-800 text-white flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>

        {{-- Menunggu --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Menunggu</p>
                <p class="text-3xl font-bold text-orange-600 mt-1">{{ $stats['menunggu'] }}</p>
                <p class="text-xs text-gray-400 mt-1">Perlu tindakan</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- Disetujui --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Disetujui</p>
                <p class="text-3xl font-bold text-green-600 mt-1">{{ $stats['disetujui'] }}</p>
                <p class="text-xs text-gray-400 mt-1">Approved & Authorized</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- Ditolak --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Ditolak</p>
                <p class="text-3xl font-bold text-red-600 mt-1">{{ $stats['ditolak'] }}</p>
                <p class="text-xs text-gray-400 mt-1">Rejected</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-red-100 text-red-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- Total User --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total User</p>
                <p class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['users'] }}</p>
                <p class="text-xs text-gray-400 mt-1">Akun terdaftar</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- ===== KARTU MENU (KLIK UNTUK MEMBUKA) ===== --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        {{-- Manajemen User --}}
        <a href="{{ route('admin.users') }}"
           class="group bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md hover:border-gray-800 hover:-translate-y-1 transition duration-200">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <svg class="w-5 h-5 text-gray-300 group-hover:text-gray-800 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Manajemen User</h3>
            <p class="text-xs text-gray-500 mt-1">Tambah, edit, reset password & hapus user.</p>
        </a>

        {{-- Report Entertainment Request --}}
        <a href="{{ route('entertainment.report') }}"
           class="group bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md hover:border-gray-800 hover:-translate-y-1 transition duration-200">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <svg class="w-5 h-5 text-gray-300 group-hover:text-gray-800 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Report Entertainment Request</h3>
            <p class="text-xs text-gray-500 mt-1">Laporan lengkap, filter & export Excel.</p>
        </a>

        {{-- Entertainment Request Dashboard --}}
        <a href="{{ route('entertainment.index') }}"
           class="group bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md hover:border-gray-800 hover:-translate-y-1 transition duration-200">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <svg class="w-5 h-5 text-gray-300 group-hover:text-gray-800 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Entertainment Request Dashboard</h3>
            <p class="text-xs text-gray-500 mt-1">Lihat & kelola semua pengajuan.</p>
        </a>

        {{-- Form Entertainment Request --}}
        <a href="{{ route('entertainment.create') }}"
           class="group bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md hover:border-gray-800 hover:-translate-y-1 transition duration-200">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <svg class="w-5 h-5 text-gray-300 group-hover:text-gray-800 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Form Entertainment Request</h3>
            <p class="text-xs text-gray-500 mt-1">Buat pengajuan entertainment baru.</p>
        </a>
    </div>

    {{-- ===== PENGAJUAN TERBARU ===== --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider">Pengajuan Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Dokumen</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company / Guest</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentRequests as $req)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-semibold text-gray-800">{{ $req->request_no }}</td>
                            <td class="px-6 py-4 text-sm">
                                <div class="font-semibold text-gray-800">{{ $req->company }}</div>
                                <div class="text-xs text-gray-500">{{ $req->guest_name }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $req->department }}</td>
                            <td class="px-6 py-4 text-center">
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
                            <td class="px-6 py-4 text-center text-sm">
                                <a href="{{ route('entertainment.show', $req->id) }}" class="text-blue-600 hover:underline">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500 italic">Belum ada pengajuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection