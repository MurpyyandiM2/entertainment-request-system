@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-4 bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm">{{ session('error') }}</div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 uppercase">Detail Entertainment Request {{ $item->request_no }}</h2>
            <p class="text-sm text-gray-500 mt-1">Diajukan pada {{ \Carbon\Carbon::parse($item->request_date)->format('d M Y') }}</p>
        </div>
        <div class="flex items-center space-x-3">
            @php
                $statusColors = [
                    'Pending'      => 'bg-amber-100 text-amber-800',
                    'Acknowledged' => 'bg-blue-100 text-blue-800',
                    'Approved'     => 'bg-green-100 text-green-800',
                    'Authorized'   => 'bg-purple-100 text-purple-800',
                    'Rejected'     => 'bg-red-100 text-red-800',
                ];
                $statusColor = $statusColors[$item->status] ?? 'bg-gray-100 text-gray-800';
            @endphp
            <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full {{ $statusColor }}">{{ $item->status }}</span>

            <a href="{{ route('entertainment.cetak', $item->id) }}"
               class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-900 text-sm font-semibold">🖨 Cetak</a>
            <a href="{{ route('entertainment.index') }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium">← Kembali</a>
        </div>
    </div>

    {{-- Card Utama --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            {{-- Informasi Acara --}}
            <div>
                <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider border-b border-gray-200 pb-2 mb-4">Informasi Acara</h3>
                <table class="w-full text-sm">
                    <tr>
                        <td class="py-2 pr-4 text-gray-500 w-1/3">Company</td>
                        <td class="py-2 font-semibold text-gray-800">{{ $item->company }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-4 text-gray-500">Guest Name</td>
                        <td class="py-2 font-semibold text-gray-800">{{ $item->guest_name }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-4 text-gray-500">Department</td>
                        <td class="py-2 font-semibold text-gray-800">{{ $item->department }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-4 text-gray-500">No. of Person</td>
                        <td class="py-2 font-semibold text-gray-800">{{ $item->no_person }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-4 text-gray-500">Entertainer</td>
                        <td class="py-2 font-semibold text-gray-800">{{ $item->entertainer ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-4 text-gray-500">Place</td>
                        <td class="py-2 font-semibold text-gray-800">{{ $item->place }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-4 text-gray-500">Date / Time</td>
                        <td class="py-2 font-semibold text-gray-800">
                            {{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}
                            @if($item->time) / {{ \Carbon\Carbon::parse($item->time)->format('H:i') }} WIB @endif
                        </td>
                    </tr>
                </table>
            </div>

            {{-- Revenue & Details --}}
            <div>
                <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider border-b border-gray-200 pb-2 mb-4">Revenue & Budget Information</h3>
                <table class="w-full text-sm">
                    <tr>
                        <td class="py-2 pr-4 text-gray-500 w-1/2">Expected Revenue</td>
                        <td class="py-2 font-semibold text-gray-800">Rp {{ number_format($item->expected_revenue ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-4 text-gray-500">YTD Revenue</td>
                        <td class="py-2 font-semibold text-gray-800">Rp {{ number_format($item->ytd_revenue ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-4 text-gray-500">Last Year Revenue</td>
                        <td class="py-2 font-semibold text-gray-800">Rp {{ number_format($item->last_year_revenue ?? 0, 0, ',', '.') }}</td>
                    </tr>
                </table>

                <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider border-b border-gray-200 pb-2 mb-4 mt-6">Details</h3>
                <table class="w-full text-sm">
                    <tr>
                        <td class="py-2 pr-4 text-gray-500 w-1/3">Items Order</td>
                        <td class="py-2 font-semibold text-gray-800">{{ $item->items_order ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 pr-4 text-gray-500 align-top">Purpose</td>
                        <td class="py-2 font-semibold text-gray-800">{{ $item->purpose }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Alur Persetujuan --}}
        <div class="mt-8 bg-gray-50 border border-gray-200 rounded-lg p-5">
            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4">Alur Persetujuan</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-center">

                {{-- Step 1: Pengajuan --}}
                <div class="bg-white border border-gray-200 rounded-lg p-4">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">1. Pengajuan</p>
                    <p class="text-sm font-bold text-green-700 mt-2">✓ Dibuat</p>
                    <p class="text-xs text-gray-600 mt-1">{{ \Carbon\Carbon::parse($item->request_date)->format('d M Y') }}</p>
                    <p class="text-xs text-gray-500">{{ $item->user->name ?? '-' }}</p>
                </div>

                {{-- Step 2: HOD --}}
                <div class="bg-white border border-gray-200 rounded-lg p-4">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">2. Head of Department</p>
                    @if($item->acknowledged_at)
                        <p class="text-sm font-bold text-green-700 mt-2">✓ Disetujui</p>
                        <p class="text-xs text-gray-600 mt-1">{{ $item->acknowledged_at->format('d M Y H:i') }} WIB</p>
                    @elseif($item->status === 'Rejected')
                        <p class="text-sm font-bold text-red-600 mt-2">✗ Ditolak oleh HOD</p>
                    @else
                        <p class="text-sm font-bold text-amber-600 mt-2">● Menunggu</p>
                    @endif
                </div>

                {{-- Step 3: Finance --}}
                <div class="bg-white border border-gray-200 rounded-lg p-4">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">3. Financial Controller</p>
                    @if($item->approved_at)
                        <p class="text-sm font-bold text-green-700 mt-2">✓ Disetujui</p>
                        <p class="text-xs text-gray-600 mt-1">{{ $item->approved_at->format('d M Y H:i') }} WIB</p>
                    @elseif($item->status === 'Rejected')
                        @if($item->acknowledged_at)
                            <p class="text-sm font-bold text-red-600 mt-2">✗ Ditolak oleh FC</p>
                        @else
                            <p class="text-sm font-bold text-red-600 mt-2">✗ Ditolak</p>
                        @endif
                    @else
                        <p class="text-sm font-bold text-amber-600 mt-2">● Menunggu</p>
                    @endif
                </div>

                {{-- Step 4: GM --}}
                <div class="bg-white border border-gray-200 rounded-lg p-4">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">4. General Manager</p>
                    @if($item->authorized_at)
                        <p class="text-sm font-bold text-green-700 mt-2">✓ Disetujui</p>
                        <p class="text-xs text-gray-600 mt-1">{{ $item->authorized_at->format('d M Y H:i') }} WIB</p>
                    @elseif($item->status === 'Rejected')
                        @if($item->approved_at)
                            <p class="text-sm font-bold text-red-600 mt-2">✗ Ditolak oleh GM</p>
                        @else
                            <p class="text-sm font-bold text-red-600 mt-2">✗ Ditolak</p>
                        @endif
                    @else
                        <p class="text-sm font-bold text-amber-600 mt-2">● Menunggu</p>
                    @endif
                </div>
            </div>

            {{-- Alasan Penolakan --}}
            @if($item->status === 'Rejected' && $item->rejection_reason)
                <div class="mt-4 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                    <p class="text-sm font-bold text-red-700">Alasan Penolakan:</p>
                    <p class="text-sm text-red-600 mt-1">{{ $item->rejection_reason }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Tombol Aksi --}}
    @php
        $canApprove = in_array($item->status, ['Pending', 'Acknowledged', 'Approved'])
            && (auth()->user()->role === $requiredRole || $isAdmin);
    @endphp

    <div class="mt-6 flex flex-wrap justify-end gap-3">
        {{-- Edit: Admin bebas edit, owner hanya saat Pending --}}
        @if($isAdmin || ($item->status == 'Pending' && $item->user_id == auth()->id()))
            <a href="{{ route('entertainment.edit', $item->id) }}"
               class="px-6 py-2.5 bg-amber-600 text-white rounded hover:bg-amber-700 shadow text-sm font-semibold">✎ Edit</a>
        @endif

        {{-- Approve / Reject: Role berwenang atau Admin --}}
        @if($canApprove)
            <form action="{{ route('entertainment.approve', $item->id) }}" method="POST" class="inline">
                @csrf
                <button type="submit"
                        class="px-6 py-2.5 bg-green-600 text-white rounded hover:bg-green-700 shadow text-sm font-semibold">
                    ✓ Setujui 
                </button>
            </form>
            <button type="button"
                    onclick="document.getElementById('rejectModal').classList.remove('hidden')"
                    class="px-6 py-2.5 bg-red-600 text-white rounded hover:bg-red-700 shadow text-sm font-semibold">
                ✗ Tolak Pengajuan
            </button>
        @endif
    </div>

    {{-- Modal Reject --}}
    <div id="rejectModal" class="hidden fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-2">Tolak Pengajuan</h3>
            <p class="text-sm text-gray-500 mb-4">Berikan alasan penolakan untuk pengajuan {{ $item->request_no }}.</p>
            <form action="{{ route('entertainment.reject', $item->id) }}" method="POST" class="space-y-4">
                @csrf
                <textarea name="rejection_reason" rows="4" required minlength="10"
                          placeholder="Tuliskan alasan penolakan (minimal 10 karakter)..."
                          class="w-full border border-gray-300 bg-gray-50 p-2.5 rounded focus:ring-2 focus:ring-red-500"></textarea>
                <div class="flex justify-end space-x-3">
                    <button type="button"
                            onclick="document.getElementById('rejectModal').classList.add('hidden')"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 text-sm font-semibold">Batal</button>
                    <button type="submit"
                            class="px-6 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-sm font-semibold">Tolak Pengajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection