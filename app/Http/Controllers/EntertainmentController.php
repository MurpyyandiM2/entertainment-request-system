<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EntertainmentRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\NewRequestMail;
use App\Mail\ApprovalNotificationMail;
use App\Exports\EntertainmentRequestsExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class EntertainmentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $stats = [
            'aktif'     => EntertainmentRequest::whereIn('status', ['Pending', 'Acknowledged', 'Approved'])->count(),
            'disetujui' => EntertainmentRequest::where('status', 'Authorized')->count(),
            'menunggu'  => EntertainmentRequest::where('status', 'Pending')->count(),
            'ditolak'   => EntertainmentRequest::where('status', 'Rejected')->count(),
        ];

        $requests = EntertainmentRequest::with('user')
            ->when($search, function ($query, $search) {
                $query->where('company', 'like', "%{$search}%")
                      ->orWhere('guest_name', 'like', "%{$search}%")
                      ->orWhere('request_no', 'like', "%{$search}%")
                      ->orWhere('department', 'like', "%{$search}%");
            })->latest()->paginate(20);

        return view('entertainment.index', compact('stats', 'requests', 'search'));
    }

    public function create()
    {
        return view('entertainment.create');
    }

    public function store(Request $request)
    {
        // ===== LANGKAH 1: Bersihkan revenue SEBELUM validasi =====
        $cleanExpected = preg_replace('/[^0-9]/', '', $request->input('expected_revenue', '0'));
        $cleanYtd = preg_replace('/[^0-9]/', '', $request->input('ytd_revenue', '0'));
        $cleanLastYear = preg_replace('/[^0-9]/', '', $request->input('last_year_revenue', '0'));

        $request->merge([
            'expected_revenue'  => $cleanExpected ?: '0',
            'ytd_revenue'       => $cleanYtd ?: '0',
            'last_year_revenue' => $cleanLastYear ?: '0',
        ]);

        // ===== LANGKAH 2: Validasi =====
        $validated = $request->validate([
            'company'           => 'required|string|max:255',
            'guest_name'        => 'required|string|max:255',
            'no_person'         => 'required|integer|min:1',
            'department'        => 'required|string|max:255',
            'date'              => 'required|date|date_format:Y-m-d',
            'place'             => 'required|string|max:255',
            'purpose'           => 'required|string',
            'items_order'       => 'nullable|string',
            'entertainer'       => 'nullable|string|max:255',
            'time'              => 'nullable|string|max:255',
            'expected_revenue'  => 'nullable|numeric',
            'ytd_revenue'       => 'nullable|numeric',
            'last_year_revenue' => 'nullable|numeric',
        ]);

        // ===== LANGKAH 3: Pastikan nilai revenue adalah integer =====
        $validated['expected_revenue'] = (int) $validated['expected_revenue'];
        $validated['ytd_revenue'] = (int) $validated['ytd_revenue'];
        $validated['last_year_revenue'] = (int) $validated['last_year_revenue'];

        // ===== LANGKAH 4: Generate nomor request =====
        $deptCodeMap = [
            'Finance'          => 'FIN',
            'Sales'            => 'RSM',
            'Kitchen'          => 'FBP',
            'Food & Beverage'  => 'FNB',
            'Legran'           => 'LEG',
            'Management'       => 'MGT',
            'Human Resources'  => 'HRD',
            'Engineering'      => 'ENG',
            'Housekeeping'     => 'HSK',
            'Front Office'     => 'FRO',
            'Security'         => 'SEC',
            'Purchasing'       => 'PUR',
            'IT'               => 'ITD',
        ];

        $userDept = auth()->user()->department;
        $deptCode = $deptCodeMap[$userDept] ?? strtoupper(substr($userDept, 0, 3));
        $bulan = date('m');
        $tahun = date('y');

        $lastRequest = EntertainmentRequest::where('department', $userDept)
            ->whereMonth('request_date', $bulan)
            ->whereYear('request_date', date('Y'))
            ->orderBy('id', 'desc')
            ->first();

        $nomor = $lastRequest ? (intval(substr($lastRequest->request_no, -4)) + 1) : 1;
        $nomorFormatted = str_pad($nomor, 4, '0', STR_PAD_LEFT);

        $validated['request_no'] = "REQ/{$deptCode}/{$bulan}/{$tahun}/{$nomorFormatted}";
        $validated['request_date'] = date('Y-m-d');
        $validated['user_id'] = auth()->id();
        $validated['department'] = $userDept;

        try {
            $date = Carbon::parse($request->date);
            $validated['date'] = $date->format('Y-m-d');
        } catch (\Exception $e) {
            return back()->withErrors(['date' => 'Format tanggal tidak valid.'])->withInput();
        }

        $newItem = EntertainmentRequest::create($validated);

        // ===== NOTIFIKASI EMAIL PENGAJUAN BARU (HOD, FC, GM) =====
        try {
            $approverRoles = ['Head of Department', 'Financial Controller', 'General Manager'];
            $recipientEmails = User::whereIn('role', $approverRoles)
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->pluck('email')
                ->unique()
                ->toArray();

            if (!empty($recipientEmails)) {
                Mail::to($recipientEmails)->send(new NewRequestMail($newItem));
            }
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email pengajuan baru: ' . $e->getMessage());
        }

        return redirect()->route('entertainment.create')
            ->with('success', 'Pengajuan berhasil disimpan dengan nomor dokumen: ' . $validated['request_no']);
    }

    public function show($id)
    {
        $item = EntertainmentRequest::findOrFail($id);
        $requiredRole = $this->requiredRole($item->status);
        $isAdmin = auth()->user()->role === 'Admin';
        return view('entertainment.show', compact('item', 'requiredRole', 'isAdmin'));
    }

    public function edit($id)
    {
        $item = EntertainmentRequest::findOrFail($id);

            if ($item->status !== 'Pending' && auth()->user()->role !== 'Admin') {
            return redirect()->route('entertainment.show', $item->id)
                ->with('error', 'Dokumen yang sudah masuk alur approval tidak dapat diedit.');
        }

        return view('entertainment.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = EntertainmentRequest::findOrFail($id);

        if ($item->status !== 'Pending' && auth()->user()->role !== 'Admin') {
            return redirect()->route('entertainment.show', $item->id)
                ->with('error', 'Dokumen yang sudah masuk alur approval tidak dapat diedit.');
        }

        $cleanExpected = preg_replace('/[^0-9]/', '', $request->input('expected_revenue', '0'));
        $cleanYtd = preg_replace('/[^0-9]/', '', $request->input('ytd_revenue', '0'));
        $cleanLastYear = preg_replace('/[^0-9]/', '', $request->input('last_year_revenue', '0'));

        $request->merge([
            'expected_revenue'  => $cleanExpected ?: '0',
            'ytd_revenue'       => $cleanYtd ?: '0',
            'last_year_revenue' => $cleanLastYear ?: '0',
        ]);

        $validated = $request->validate([
            'company'           => 'required|string|max:255',
            'guest_name'        => 'required|string|max:255',
            'no_person'         => 'required|integer|min:1',
            'department'        => 'required|string|max:255',
            'date'              => 'required|date|date_format:Y-m-d',
            'place'             => 'required|string|max:255',
            'purpose'           => 'required|string',
            'items_order'       => 'nullable|string',
            'entertainer'       => 'nullable|string|max:255',
            'time'              => 'nullable|string|max:255',
            'expected_revenue'  => 'nullable|numeric',
            'ytd_revenue'       => 'nullable|numeric',
            'last_year_revenue' => 'nullable|numeric',
        ]);

        $validated['expected_revenue'] = (int) $validated['expected_revenue'];
        $validated['ytd_revenue'] = (int) $validated['ytd_revenue'];
        $validated['last_year_revenue'] = (int) $validated['last_year_revenue'];

        try {
            $date = Carbon::parse($request->date);
            $validated['date'] = $date->format('Y-m-d');
        } catch (\Exception $e) {
            return back()->withErrors(['date' => 'Format tanggal tidak valid.'])->withInput();
        }

        $item->update($validated);

        return redirect()->route('entertainment.show', $item->id)
            ->with('success', 'Perubahan data berhasil disimpan.');
    }

    public function profile()
    {
        return view('entertainment.profile');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'old_password' => ['required'],
            'new_password' => ['required', 'min:6', 'confirmed'],
        ]);

        $user = auth()->user();

        if (!Hash::check($validated['old_password'], $user->password)) {
            return back()->withErrors(['old_password' => 'Password lama salah.']);
        }

        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return back()->with('success', 'Password berhasil diubah.');
    }

    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        $user->password = Hash::make('123456');
        $user->save();

        return back()->with('success', "Password {$user->name} telah direset ke default (123456).");
    }

    public function cetak($id)
    {
        $item = EntertainmentRequest::findOrFail($id);
        return view('entertainment.cetak', compact('item'));
    }

    private function requiredRole($status)
    {
        $map = [
            'Pending'      => 'Head of Department',
            'Acknowledged' => 'Financial Controller',
            'Approved'     => 'General Manager',
        ];
        return $map[$status] ?? null;
    }

    public function approve($id)
    {
        $item = EntertainmentRequest::findOrFail($id);
        $user = auth()->user();

        if ($user->role !== 'Admin' && $this->requiredRole($item->status) !== $user->role) {
            return redirect()->route('entertainment.show', $item->id)
                ->with('error', 'Anda tidak memiliki wewenang. Tahap ini harus disetujui oleh: ' . $this->requiredRole($item->status));
        }

        /* 
        // =========================================================================
        // LOGIKA UTAMA (AKTIFKAN KODE DI BAWAH INI JIKA GM SUDAH AVAILABLE / TERSEDIA)
        // =========================================================================
        $flow = [
            'Pending'      => 'Acknowledged',
            'Acknowledged' => 'Approved',
            'Approved'     => 'Authorized',
        ];

        if (isset($flow[$item->status])) {
            $next = $flow[$item->status];
            $item->status = $next;

            if ($next === 'Acknowledged') { $item->acknowledged_at = now(); }
            if ($next === 'Approved')     { $item->approved_at = now(); }
            if ($next === 'Authorized')   { $item->authorized_at = now(); }

            $item->save();

            // Notifikasi Email
            try {
                if ($next === 'Acknowledged') {
                    $fcEmails = User::where('role', 'Financial Controller')->whereNotNull('email')->where('email', '!=', '')->pluck('email')->toArray();
                    if (!empty($fcEmails)) { Mail::to($fcEmails)->send(new ApprovalNotificationMail($item, 'Financial Controller', 'disetujui oleh Head of Department (HOD)')); }
                } elseif ($next === 'Approved') {
                    $gmEmails = User::where('role', 'General Manager')->whereNotNull('email')->where('email', '!=', '')->pluck('email')->toArray();
                    if (!empty($gmEmails)) { Mail::to($gmEmails)->send(new ApprovalNotificationMail($item, 'General Manager', 'disetujui oleh Financial Controller (FC)')); }
                }
            } catch (\Exception $e) { Log::error('Gagal mengirim email persetujuan: ' . $e->getMessage()); }
        }
        */

        // =========================================================================
        // LOGIKA SEMENTARA (POSISI GM VACANT / UNAVAILABLE):
        // Saat FC menyetujui (Acknowledged), status dokumen LANGSUNG menjadi 'Authorized'
        // dan tanggal approved_at & authorized_at otomatis terisi dengan waktu yang sama.
        // =========================================================================
        $flow = [
            'Pending'      => 'Acknowledged',
            'Acknowledged' => 'Authorized', // FC Approve langsung otomatis mengotorisasi dokumen
        ];

        if (isset($flow[$item->status])) {
            $next = $flow[$item->status];
            $item->status = $next;

            $now = now();
            if ($next === 'Acknowledged') {
                $item->acknowledged_at = $now;
            } elseif ($next === 'Authorized') {
                $item->approved_at   = $now;
                $item->authorized_at = $now;
            }

            $item->save();

            // Notifikasi Email saat HOD menyetujui -> ke FC
            try {
                if ($next === 'Acknowledged') {
                    $fcEmails = User::where('role', 'Financial Controller')
                        ->whereNotNull('email')
                        ->where('email', '!=', '')
                        ->pluck('email')
                        ->toArray();

                    if (!empty($fcEmails)) {
                        Mail::to($fcEmails)->send(new ApprovalNotificationMail($item, 'Financial Controller', 'disetujui oleh Head of Department (HOD)'));
                    }
                }
            } catch (\Exception $e) {
                Log::error('Gagal mengirim email persetujuan: ' . $e->getMessage());
            }
        }

        return redirect()->route('entertainment.show', $item->id)
            ->with('success', 'Status dokumen diperbarui menjadi: ' . $item->status);
    }

    public function reject(Request $request, $id)
    {
        $item = EntertainmentRequest::findOrFail($id);
        $user = auth()->user();

        $approvers = ['Head of Department', 'Financial Controller', 'General Manager', 'Admin'];
        if (!in_array($user->role, $approvers)) {
            return redirect()->route('entertainment.show', $item->id)
                ->with('error', 'Hanya pejabat berwenang yang dapat menolak pengajuan.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:10',
        ]);

        $item->status = 'Rejected';
        $item->rejection_reason = $validated['rejection_reason'];
        $item->save();

        return redirect()->route('entertainment.show', $item->id)
            ->with('error', 'Pengajuan ditolak. Alasan: ' . $validated['rejection_reason']);
    }

    // ==========================================
    // FITUR REPORT & EXPORT EXCEL
    // ==========================================

    public function report(Request $request)
    {
        $statuses = ['Pending', 'Acknowledged', 'Approved', 'Authorized', 'Rejected'];
        $departments = EntertainmentRequest::select('department')->distinct()->pluck('department');

        $filters = [
            'status'     => $request->input('status'),
            'start_date' => $request->input('start_date'),
            'end_date'   => $request->input('end_date'),
            'department' => $request->input('department'),
        ];

        $query = EntertainmentRequest::with(['user']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['start_date'])) {
            $query->whereDate('request_date', '>=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $query->whereDate('request_date', '<=', $filters['end_date']);
        }
        if (!empty($filters['department'])) {
            $query->where('department', $filters['department']);
        }

        // Diubah menjadi 20 data per halaman
        $requests = $query->orderBy('request_date', 'desc')->paginate(20);

        return view('entertainment.report', compact('statuses', 'departments', 'filters', 'requests'));
    }

    public function export(Request $request)
    {
        $filters = [
            'status'     => $request->input('status'),
            'start_date' => $request->input('start_date'),
            'end_date'   => $request->input('end_date'),
            'department' => $request->input('department'),
        ];

        $filename = 'Laporan_Entertainment_' . date('Y-m-d_His') . '.xlsx';
        return Excel::download(new EntertainmentRequestsExport($filters), $filename);
    }
}