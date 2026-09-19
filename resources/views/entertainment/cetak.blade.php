<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak {{ $item->request_no }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #000; background: #eef1f4; margin: 0; padding: 24px 12px; }
        .sheet { max-width: 820px; margin: 0 auto; background: #fff; padding: 28px 32px; box-shadow: 0 1px 5px rgba(0,0,0,.2); }
        .head { text-align: center; background: #eef2f7; border-bottom: 3px solid #1f3864; padding: 10px 0 8px; }
        .head h1 { margin: 0; font-size: 16px; letter-spacing: 2px; color: #1f3864; }
        .head p { margin: 2px 0 0; font-size: 11px; letter-spacing: 2px; color: #1f3864; }
        .rowmeta { display: flex; justify-content: space-between; align-items: flex-start; margin-top: 10px; }
        table.mleft { border-collapse: collapse; }
        table.mleft td { border: 1px solid #8a8a8a; padding: 3px 10px; font-size: 11px; }
        table.mleft td.lbl { font-weight: bold; color: #1f4e79; background: #eef2f7; }
        .mright { text-align: right; font-size: 11px; line-height: 1.6; }
        .bar { background: #1f4e79; color: #fff; text-align: center; font-weight: bold; padding: 6px; letter-spacing: 2px; margin: 16px 0 10px; font-size: 12px; border: 1px solid #16324f; }
        .fields { display: grid; grid-template-columns: 1fr 1fr; gap: 10px 30px; margin-top: 14px; }
        .col { display: flex; flex-direction: column; gap: 10px; }
        .field { display: flex; gap: 10px; }
        .flabel { width: 110px; flex-shrink: 0; font-weight: bold; color: #1f4e79; padding-top: 5px; }
        .fbox { flex: 1; padding: 4px 8px; min-height: 26px; }
        .tall { min-height: 60px; }
        .boxed { border: 1px solid #8a8a8a; background: #fbf7ea; }
        
        /* CSS Penyesuaian Bagian Revenue full width */
        .rev { display: flex; flex-direction: column; gap: 10px; width: 100%; }
        .rev .field { display: flex; gap: 10px; align-items: center; width: 100%; }
        .rev .flabel { width: 130px; flex-shrink: 0; font-weight: bold; color: #1f4e79; padding-top: 0; }

        /* Full width fields untuk Items Order & Purpose */
        .full-field { display: flex; flex-direction: column; gap: 10px; width: 100%; margin-top: 10px; }
        .full-field .field { display: flex; gap: 10px; width: 100%; }
        .full-field .flabel { width: 110px; flex-shrink: 0; font-weight: bold; color: #1f4e79; padding-top: 5px; }
        .full-field .fbox { flex: 1; padding: 4px 8px; min-height: 26px; }
        .pre-line { white-space: pre-line; word-break: break-word; line-height: 1.35; }
        
        table.sign { width: 100%; border-collapse: collapse; }
        table.sign th { background: #1f4e79; color: #fff; border: 1px solid #000; padding: 5px 4px; font-size: 10.5px; }
        
        /* Styling khusus cell tanda tangan agar teks turun ke bawah dan center */
        table.sign td.space { 
            border: 1px solid #000; 
            height: 70px; 
            background: #fbf7ea; 
            vertical-align: bottom !important; 
            text-align: center !important; 
            padding-bottom: 6px !important;
        }
        .sign-name { 
            font-size: 11px; 
            font-weight: bold; 
            text-align: center; 
            width: 100%; 
            display: block; 
        }

        table.sign td.date { border: none; height: auto; padding: 4px 2px 0; font-size: 10px; font-style: italic; text-align: center; }
        .note { font-size: 10px; font-style: italic; color: #555; margin-top: 6px; }
        .foot { margin-top: 14px; font-size: 10px; color: #444; border-top: 1px solid #ccc; padding-top: 6px; }
        .ctrl { display: flex; gap: 4px; max-width: 820px; margin: 14px auto 0; }
        .btn { flex: 1; display: block; padding: 9px 0; color: #fff; font-weight: bold; text-align: center; border: none; cursor: pointer; font-size: 12px; letter-spacing: 1px; text-decoration: none; }
        .btn.cetak { background: #1f4e79; }
        .btn.kembali { background: #c00000; }
        @media print {
            body { background: #fff; padding: 0; color: #000; }
            .sheet { max-width: 100%; box-shadow: none; padding: 0; }
            .no-print { display: none; }

            /* Tulisan Bar dibuat hitam pekat dengan background abu-abu terang dan border hitam */
            .bar {
                background: #f0f0f0 !important;
                color: #000000 !important;
                border: 1.5px solid #000000 !important;
                font-weight: bold !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            /* Header Tabel Approval dibuat hitam pekat dengan background abu-abu terang dan border hitam */
            table.sign th {
                background: #f0f0f0 !important;
                color: #000000 !important;
                border: 1px solid #000000 !important;
                font-weight: bold !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            /* Border sel tanda tangan tetap tegas */
            table.sign td.space {
                border: 1px solid #000000 !important;
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            table.sign td.date {
                color: #000000 !important;
            }

            /* Pastikan teks header, label, dan border konsisten rapi saat print */
            .head {
                background: #f7f9fa !important;
                border-bottom: 2.5px solid #000000 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .head h1, .head p {
                color: #000000 !important;
            }
            .flabel, table.mleft td.lbl {
                color: #000000 !important;
            }
            table.mleft td {
                border: 1px solid #000000 !important;
            }
            .boxed {
                border: 1px solid #000000 !important;
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
        @page { size: A4; margin: 12mm; }
    </style>
</head>
<body>
    @php
        $kosong = fn($v) => is_null($v) || $v === '';
        $rp = fn($v) => 'Rp ' . number_format($v ?? 0, 0, ',', '.');

        // 1. HOD: Menyesuaikan spesifik HOD berdasarkan Departemen pengajuan
        $hodUser = $item->acknowledged_by_user 
            ?? \App\Models\User::where('role', 'Head of Department')
                ->where('department', $item->department)
                ->first() 
            ?? \App\Models\User::where('role', 'Head of Department')->first();

        // 2. FC: Financial Controller (Handrianto Tjiptogarsono)
        $fcUser = $item->approved_by_user 
            ?? \App\Models\User::where('role', 'Financial Controller')->first();

        // 3. GM: General Manager (Saat ini posisi GM diset VACANT terlebih dahulu)
        /*
        // UNKOMENTAR KODE DI BAWAH INI JIKA SUDAH ADA USER GENERAL MANAGER DI SISTEM:
        $gmUser = $item->authorized_by_user 
            ?? \App\Models\User::where('role', 'General Manager')->first();
        $gmName = $gmUser->name ?? 'VACANT';
        */
        $gmName = 'VACANT';

        // 4. Cost Control
        $ccUser = $item->recorded_by_user 
            ?? \App\Models\User::where('role', 'Cost Control')->first();

        // Cek apakah masing-masing role telah melakukan aksi (Setuju / Tolak)
        $hodActed = $item->acknowledged_at || ($item->status === 'Rejected' && !$item->acknowledged_at);
        $fcActed  = $item->approved_at || ($item->status === 'Rejected' && $item->acknowledged_at && !$item->approved_at);
        $gmActed  = $item->authorized_at || ($item->status === 'Rejected' && $item->approved_at && !$item->authorized_at);
        $ccActed  = !empty($item->recorded_at);
    @endphp

    <div class="sheet">
        {{-- Header --}}
        <div class="head">
            <h1>HOTEL GRAN MAHAKAM</h1>
            <p>ENTERTAINMENT REQUEST FORM</p>
        </div>

        {{-- Request No/Date (kiri) & No. Dokumen/Status (kanan atas) --}}
        <div class="rowmeta">
            <table class="mleft">
                <tr><td class="lbl">Request No.</td><td>{{ $item->request_no }}</td></tr>
                <tr><td class="lbl">Request Date</td><td>{{ \Carbon\Carbon::parse($item->request_date)->format('d M Y') }}</td></tr>
            </table>
            <div class="mright">
                Status: <b>{{ $item->status }}</b>
            </div>
        </div>

        {{-- Field utama --}}
        <div class="fields">
            <div class="col">
                <div class="field"><span class="flabel">Company / Client</span><span class="fbox {{ $kosong($item->company) ? 'nobox' : 'boxed' }}">{{ $item->company }}</span></div>
                <div class="field"><span class="flabel">Guest Name</span><span class="fbox {{ $kosong($item->guest_name) ? 'nobox' : 'boxed' }}">{{ $item->guest_name }}</span></div>
                <div class="field"><span class="flabel">Entertainer</span><span class="fbox {{ $kosong($item->entertainer) ? 'nobox' : 'boxed' }}">{{ $item->entertainer }}</span></div>
                <div class="field"><span class="flabel">Date</span><span class="fbox {{ $kosong($item->date) ? 'nobox' : 'boxed' }}">{{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}</span></div>
                <div class="field"><span class="flabel">Place</span><span class="fbox {{ $kosong($item->place) ? 'nobox' : 'boxed' }}">{{ $item->place }}</span></div>
            </div>
            <div class="col">
                <div class="field"><span class="flabel">No. of Person</span><span class="fbox {{ $kosong($item->no_person) ? 'nobox' : 'boxed' }}">{{ $item->no_person }}</span></div>
                <div class="field"><span class="flabel">Department</span><span class="fbox {{ $kosong($item->department) ? 'nobox' : 'boxed' }}">{{ $item->department }}</span></div>
                <div class="field"><span class="flabel">Time</span><span class="fbox {{ $kosong($item->time) ? 'nobox' : 'boxed' }}">{{ \Carbon\Carbon::parse($item->time)->format('H:i') }} WIB </span></div>
            </div>
        </div>

        {{-- Full Width Items Order & Purpose --}}
        <div class="full-field">
            <div class="field"><span class="flabel">Items Order</span><span class="fbox tall boxed pre-line">{{ $item->items_order ?? '-' }}</span></div>
            <div class="field"><span class="flabel">Purpose</span><span class="fbox tall boxed pre-line">{{ $item->purpose }}</span></div>
        </div>

        {{-- Revenue & Budget Information --}}
        <div class="bar">REVENUE &amp; BUDGET INFORMATION</div>
        <div class="fields">
            <div class="col">
                <div class="field">
                    <span class="flabel">Expected Revenue</span>
                    <span class="fbox boxed">{{ $rp($item->expected_revenue) }}</span>
                </div>
                <div class="field">
                    <span class="flabel">Last Year Revenue</span>
                    <span class="fbox boxed">{{ $rp($item->last_year_revenue) }}</span>
                </div>
                <div class="field">
                    <span class="flabel">YTD Revenue</span>
                    <span class="fbox boxed">{{ $rp($item->ytd_revenue) }}</span>
                </div>
            </div>
            <div class="col">
                {{-- Kolom kanan dibiarkan kosong agar lebar box kiri terbatasi --}}
            </div>
        </div>

        {{-- Approval & Record --}}
        <div class="bar">APPROVAL &amp; RECORD</div>
        <table class="sign">
            <tr>
                <th>Prepared by<br>{{ $item->department }}</th>
                <th>Acknowledged by<br>Head of Department</th>
                <th>Approved by<br>Financial Controller</th>
                <th>Authorized by<br>General Manager</th>
                <th>Recorded by<br>Cost Control</th>
            </tr>
            <tr>
                <td class="space">
                    <span class="sign-name">{{ $item->prepared_by_user->name ?? $item->user->name ?? '' }}</span>
                </td>
                <td class="space">
                    <span class="sign-name">{{ $hodActed ? ($hodUser->name ?? '') : '' }}</span>
                </td>
                <td class="space">
                    <span class="sign-name">{{ $fcActed ? ($fcUser->name ?? '') : '' }}</span>
                </td>
                <td class="space">
                    <span class="sign-name">{{ $gmActed ? $gmName : '' }}</span>
                </td>
                <td class="space">
                    <span class="sign-name">{{ $ccActed ? ($ccUser->name ?? '') : '' }}</span>
                </td>
            </tr>
            <tr>
                <td class="date">Date: {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d M Y H:i \W\I\B') : '' }}</td>
                <td class="date">{{ $hodActed ? 'Date: ' . \Carbon\Carbon::parse($item->acknowledged_at ?? $item->updated_at)->format('d M Y H:i \W\I\B') : '' }}</td>
                <td class="date">{{ $fcActed ? 'Date: ' . \Carbon\Carbon::parse($item->approved_at ?? $item->updated_at)->format('d M Y H:i \W\I\B') : '' }}</td>
                <td class="date">{{ $gmActed ? 'Date: ' . \Carbon\Carbon::parse($item->authorized_at ?? $item->updated_at)->format('d M Y H:i \W\I\B') : '' }}</td>
                <td class="date">{{ $ccActed ? 'Date: ' . \Carbon\Carbon::parse($item->recorded_at)->format('d M Y H:i \W\I\B') : '' }}</td>
            </tr>
        </table>
        <p class="note">Enter initials/name and date in the columns provided. The document is valid after hierarchical approval.</p>

        {{-- Footer meta --}}
        <div class="foot">
            Submission Date: {{ \Carbon\Carbon::parse($item->request_date)->format('d M Y') }} &nbsp;|&nbsp;
            Printed on: {{ now()->format('d M Y H:i') }} &nbsp;|&nbsp;
            Status: {{ $item->status }}
        </div>
    </div>

    {{-- Kontrol aplikasi --}}
    <div class="ctrl no-print">
        <button onclick="window.print()" class="btn cetak">🖨️ PRINT / SAVE PDF</button>
        <a href="{{ route('entertainment.show', $item->id) }}" class="btn kembali">← BACK TO DETAILS</a>
    </div>
</body>
</html>