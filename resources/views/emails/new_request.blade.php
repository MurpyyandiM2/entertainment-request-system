<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pengajuan Entertainment Baru</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f4f6f8; color: #333; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .header { background-color: #1f2937; color: #ffffff; padding: 24px; text-align: center; }
        .header h1 { margin: 0; font-size: 20px; font-weight: bold; letter-spacing: 1px; }
        .header p { margin: 4px 0 0; font-size: 12px; color: #9ca3af; }
        .body { padding: 24px; }
        .alert { background-color: #eff6ff; border-left: 4px solid #3b82f6; padding: 12px 16px; margin-bottom: 20px; border-radius: 4px; }
        .alert p { margin: 0; font-size: 14px; color: #1e40af; }
        table.details { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px; }
        table.details td { padding: 8px 0; border-bottom: 1px solid #f3f4f6; }
        table.details td.label { font-weight: bold; color: #6b7280; width: 40%; }
        table.details td.value { color: #111827; }
        .btn-container { text-align: center; margin: 28px 0 16px; }
        .btn { display: inline-block; background-color: #1f2937; color: #ffffff; padding: 12px 28px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 14px; }
        .footer { background-color: #f9fafb; padding: 16px; text-align: center; font-size: 12px; color: #9ca3af; border-top: 1px solid #e5e7eb; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>HOTEL GRAN MAHAKAM</h1>
            <p>ENTERTAINMENT REQUEST SYSTEM</p>
        </div>
        <div class="body">
            <div class="alert">
                <p><strong>Pemberitahuan Pengajuan Baru!</strong> Terdapat pengajuan Entertainment Request baru yang memerlukan tinjauan persetujuan.</p>
            </div>

            <table class="details">
                <tr>
                    <td class="label">No. Dokumen</td>
                    <td class="value"><strong>{{ $requestItem->request_no }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Tanggal Pengajuan</td>
                    <td class="value">{{ \Carbon\Carbon::parse($requestItem->request_date)->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td class="label">Company / Client</td>
                    <td class="value">{{ $requestItem->company }}</td>
                </tr>
                <tr>
                    <td class="label">Nama Tamu</td>
                    <td class="value">{{ $requestItem->guest_name }}</td>
                </tr>
                <tr>
                    <td class="label">Department</td>
                    <td class="value">{{ $requestItem->department }}</td>
                </tr>
                <tr>
                    <td class="label">Dibuat Oleh</td>
                    <td class="value">{{ $requestItem->user->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Status Saat Ini</td>
                    <td class="value"><span style="background: #fef3c7; color: #92400e; padding: 3px 8px; border-radius: 12px; font-size: 12px; font-weight: bold;">{{ $requestItem->status }}</span></td>
                </tr>
            </table>

            <div class="btn-container">
                <a href="{{ route('entertainment.show', $requestItem->id) }}" class="btn">Lihat Detail & Tanggapi Pengajuan</a>
            </div>
        </div>
        <div class="footer">
            <p>Email ini dikirim secara otomatis oleh Sistem Entertainment Request Hotel Gran Mahakam.<br>Mohon tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html>
