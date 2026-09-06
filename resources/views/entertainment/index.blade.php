@extends('layouts.app')

@section('content')
    {{-- ===== HERO HEADER ===== --}}
    <div class="bg-gradient-to-r from-gray-800 to-gray-900 rounded-xl p-6 md:p-8 text-white shadow-md mb-6 relative overflow-hidden flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="relative z-10">
            <p class="text-xs uppercase tracking-widest text-gray-400 mb-1">{{ now()->format('d M Y') }}</p>
            <h2 class="text-2xl md:text-3xl font-bold uppercase">DASHBOARD ENTERTAINMENT REQUEST </h2>
            <p class="text-sm text-gray-300 mt-2 max-w-xl">
                Selamat datang, <strong>{{ auth()->user()->name }}</strong>. <br>
                Pantau alur persetujuan dokumen, kelola pengajuan, dan buat permintaan baru dari satu tempat.
            </p>
            <div class="mt-4">
                <a href="{{ route('entertainment.create') }}" class="inline-flex items-center px-4 py-2 bg-white text-gray-800 hover:bg-gray-100 rounded-lg text-sm font-semibold transition shadow-sm">
                    + Buat Pengajuan Baru
                </a>
            </div>
        </div>
        <div class="shrink-0 z-10 bg-white p-3.5 md:p-4 rounded-2xl shadow-lg border border-gray-100 flex items-center justify-center">
            <img src="{{ asset('img/Logo Hotel Gran Mahakam.png') }}" alt="Hotel Gran Mahakam" class="h-20 md:h-28 w-auto object-contain">
        </div>
    </div>

    {{-- Kartu Ringkasan dengan Ikon --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        {{-- Permintaan Aktif --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Permintaan Aktif</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['aktif'] }}</p>
                <p class="text-xs text-gray-400 mt-1">Sedang berjalan</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-gray-800 text-white flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>

        {{-- Permintaan Disetujui --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Permintaan Disetujui</p>
                <p class="text-3xl font-bold text-green-600 mt-1">{{ $stats['disetujui'] }}</p>
                <p class="text-xs text-gray-400 mt-1">Authorized</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- Permintaan Menunggu --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Permintaan Menunggu</p>
                <p class="text-3xl font-bold text-orange-600 mt-1">{{ $stats['menunggu'] }}</p>
                <p class="text-xs text-gray-400 mt-1">Perlu tindakan</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- Permintaan Ditolak --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Permintaan Ditolak</p>
                <p class="text-3xl font-bold text-red-600 mt-1">{{ $stats['ditolak'] }}</p>
                <p class="text-xs text-gray-400 mt-1">Rejected</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-red-100 text-red-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Pencarian --}}
    <form action="{{ route('entertainment.index') }}" method="GET" class="mb-4">
        <div class="flex">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari no. dokumen, company, tamu, atau departemen..."
                class="w-full border border-gray-300 p-2.5 rounded-l bg-white focus:ring-2 focus:ring-gray-500">
            <button type="submit" class="px-5 py-2.5 bg-gray-800 text-white rounded-r hover:bg-gray-900 text-sm"> Cari</button>
        </div>
    </form>

    {{-- Tabel Pengajuan --}}
    <div class="overflow-x-auto bg-white rounded-lg shadow-sm border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Dokumen</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company / Guest</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dibuat Oleh</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($requests as $req)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-semibold text-gray-800">{{ $req->request_no }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ \Carbon\Carbon::parse($req->request_date)->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">
                            <div class="font-semibold">{{ $req->company }}</div>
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
                            <a href="{{ route('entertainment.show', $req->id) }}" class="text-gray-700 hover:underline">Detail</a>
                            
                            @if($req->status == 'Pending')
                                <span class="text-gray-300">|</span>
                                <a href="{{ route('entertainment.edit', $req->id) }}" class="text-amber-600 hover:underline">Edit</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500 italic text-sm">
                            Belum ada data pengajuan yang cocok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Navigasi Halaman / Paginasi --}}
    <div class="mt-4">
        {{ $requests->appends(['search' => $search])->links() }}
    </div>
@endsection