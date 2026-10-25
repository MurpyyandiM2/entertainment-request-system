<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EntertainmentRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Mail\NewRequestMail;
use App\Mail\ApprovalNotificationMail;
use App\Exports\EntertainmentRequestsExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class EntertainmentController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        if ($user && $user->role === 'Admin') {
            return redirect()->route('admin.dashboard');
        }

        $isGlobalViewer = in_array($user->role, ['Financial Controller', 'General Manager', 'Admin']);

        $statuses = ['Pending', 'Acknowledged', 'Approved', 'Authorized', 'Rejected'];

        if ($isGlobalViewer) {
            $departments = EntertainmentRequest::select('department')
                ->whereNotNull('department')
                ->where('department', '!=', '')
                ->distinct()
                ->orderBy('department')
                ->pluck('department');
            $selectedDepartment = $request->input('department');
        } else {
            $departments = collect([$user->department])->filter();
            $selectedDepartment = $user->department;
        }

        $filters = [
            'search'     => $request->input('search'),
            'department' => $selectedDepartment,
            'status'     => $request->input('status'),
        ];

        $baseStatsQuery = EntertainmentRequest::query();
        if (!$isGlobalViewer) {
            $baseStatsQuery->where('department', $user->department);
        }

        $stats = [
            'total'        => (clone $baseStatsQuery)->whereIn('status', ['Pending', 'Acknowledged', 'Approved'])->count(),
            'aktif'        => (clone $baseStatsQuery)->whereIn('status', ['Pending', 'Acknowledged', 'Approved'])->count(),
            'menunggu'     => (clone $baseStatsQuery)->where('status', 'Pending')->count(),
            'acknowledged' => (clone $baseStatsQuery)->where('status', 'Acknowledged')->count(),
            'disetujui'    => (clone $baseStatsQuery)->whereIn('status', ['Approved', 'Authorized'])->count(),
            'ditolak'      => (clone $baseStatsQuery)->where('status', 'Rejected')->count(),
        ];

        $query = EntertainmentRequest::with('user');

        if (!$isGlobalViewer) {
            $query->where('department', $user->department);
        } elseif (!empty($filters['department'])) {
            $query->where('department', $filters['department']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('company', 'like', "%{$search}%")
                  ->orWhere('guest_name', 'like', "%{$search}%")
                  ->orWhere('request_no', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }

        $requests = $query->latest()->paginate(10)->withQueryString();

        return view('entertainment.index', compact('stats', 'requests', 'filters', 'statuses', 'departments', 'isGlobalViewer'));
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
            'company'           => 'nullable|string|max:255',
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
        $validated['company'] = $validated['company'] ?? '';

        // ===== LANGKAH 4: Generate nomor request =====
        $deptCodeMap = [
            'Front Office'                    => 'FO',
            'Sales & Marketing'               => 'RSM',
            'Security'                        => 'SEC',
            'Human Resources'                 => 'HRD',
            'Executive Office'                => 'EO',
            'Engineering'                     => 'PM',
            'Housekeeping'                    => 'HK',
            'Finance'                         => 'FIN',
            'Food & Beverage Product/Kitchen' => 'FBP',
            'Legran'                          => 'CS',
            'Bar & Lounge'                    => 'LB',
            'Room Service'                    => 'RS',
            'Marketing Communication'         => 'PR',
            // Fallback alias jika ada data lama
            'Sales'                           => 'RSM',
            'Kitchen'                         => 'FBP',
        ];

        $userDept = auth()->user()->department ?? '';
        $deptCode = !empty($userDept) 
            ? ($deptCodeMap[$userDept] ?? strtoupper(substr($userDept, 0, 3))) 
            : 'MGT';
        $bulan = date('m');
        $tahun = date('y');

        try {
            $date = Carbon::parse($request->date);
            $validated['date'] = $date->format('Y-m-d');
        } catch (\Exception $e) {
            return back()->withErrors(['date' => 'Format tanggal tidak valid.'])->withInput();
        }

        $validated['request_date'] = date('Y-m-d');
        $validated['user_id'] = auth()->id();
        $validated['department'] = $userDept;

        // shortcut: DB transaction with lockForUpdate ensures collision-free sequence numbers under concurrency
        $newItem = DB::transaction(function () use ($userDept, $deptCode, $bulan, $tahun, $validated) {
            $lastRequest = EntertainmentRequest::where('department', $userDept)
                ->whereMonth('request_date', $bulan)
                ->whereYear('request_date', date('Y'))
                ->lockForUpdate()
                ->orderBy('id', 'desc')
                ->first();

            $nomor = $lastRequest ? (intval(substr($lastRequest->request_no, -4)) + 1) : 1;
            $nomorFormatted = str_pad($nomor, 4, '0', STR_PAD_LEFT);

            $validated['request_no'] = "REQ/{$deptCode}/{$bulan}/{$tahun}/{$nomorFormatted}";

            return EntertainmentRequest::create($validated);
        });

        // ===== NOTIFIKASI EMAIL PENGAJUAN BARU (HOD SESUAI DEPARTEMEN SAJA) =====
        try {
            $recipients = User::whereNotNull('email')
                ->where('email', '!=', '')
                ->where('role', 'Head of Department')
                ->where('department', $newItem->department)
                ->get();

            foreach ($recipients as $recipient) {
                Mail::to($recipient->email)->send(new NewRequestMail($newItem, $recipient->name, $recipient->role, $recipient->gender));
            }
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email pengajuan baru: ' . $e->getMessage());
        }

        return redirect()->route('entertainment.create')
            ->with('success', 'Request successfully submitted with document number: ' . $newItem->request_no);
    }

    public function show($id)
    {
        $item = EntertainmentRequest::with('user')->findOrFail($id);
        $user = auth()->user();
        $isGlobalViewer = in_array($user->role, ['Financial Controller', 'General Manager', 'Admin']);

        if (!$isGlobalViewer && $user->department !== $item->department) {
            abort(403, 'Unauthorized access to request from another department.');
        }

        $requiredRole = $this->requiredRole($item->status);
        $isAdmin = $user->role === 'Admin';
        return view('entertainment.show', compact('item', 'requiredRole', 'isAdmin'));
    }

    public function edit($id)
    {
        $item = EntertainmentRequest::findOrFail($id);
        $user = auth()->user();
        $isGlobalViewer = in_array($user->role, ['Financial Controller', 'General Manager', 'Admin']);

        if (!$isGlobalViewer && $user->department !== $item->department) {
            abort(403, 'Unauthorized access to request from another department.');
        }

        if ($item->status !== 'Pending' && $user->role !== 'Admin') {
            return redirect()->route('entertainment.show', $item->id)
                ->with('error', 'Documents that have entered the approval workflow cannot be edited.');
        }

        return view('entertainment.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = EntertainmentRequest::findOrFail($id);
        $user = auth()->user();
        $isGlobalViewer = in_array($user->role, ['Financial Controller', 'General Manager', 'Admin']);

        if (!$isGlobalViewer && $user->department !== $item->department) {
            abort(403, 'Unauthorized access to request from another department.');
        }

        if ($item->status !== 'Pending' && $user->role !== 'Admin') {
            return redirect()->route('entertainment.show', $item->id)
                ->with('error', 'Documents that have entered the approval workflow cannot be edited.');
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
            'company'           => 'nullable|string|max:255',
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
        $validated['company'] = $validated['company'] ?? '';

        try {
            $date = Carbon::parse($request->date);
            $validated['date'] = $date->format('Y-m-d');
        } catch (\Exception $e) {
            return back()->withErrors(['date' => 'Invalid date format.'])->withInput();
        }

        // Prevent non-admin users from tampering with department assignment
        if ($user->role !== 'Admin') {
            $validated['department'] = $item->department;
        }

        $item->update($validated);

        // Send email notification again to HOD if request is still Pending
        if ($item->status === 'Pending') {
            try {
                $recipients = User::whereNotNull('email')
                    ->where('email', '!=', '')
                    ->where('role', 'Head of Department')
                    ->where('department', $item->department)
                    ->get();

                foreach ($recipients as $recipient) {
                    Mail::to($recipient->email)->send(new NewRequestMail($item, $recipient->name, $recipient->role, $recipient->gender));
                }
            } catch (\Exception $e) {
                Log::error('Gagal mengirim email pengajuan revisi ke HOD: ' . $e->getMessage());
            }
        }

        return redirect()->route('entertainment.show', $item->id)
            ->with('success', 'Changes saved successfully and notification email re-sent to HOD.');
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
            return back()->withErrors(['old_password' => 'Incorrect current password.']);
        }

        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return back()->with('success', 'Password changed successfully.');
    }

    public function cetak($id)
    {
        $item = EntertainmentRequest::findOrFail($id);
        $user = auth()->user();
        $isGlobalViewer = in_array($user->role, ['Financial Controller', 'General Manager', 'Admin']);

        if (!$isGlobalViewer && $user->department !== $item->department) {
            abort(403, 'Unauthorized access to request from another department.');
        }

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
                ->with('error', 'You do not have authorization. This stage must be approved by: ' . $this->requiredRole($item->status));
        }

        if ($user->role === 'Head of Department' && $user->department !== $item->department) {
            return redirect()->route('entertainment.show', $item->id)
                ->with('error', 'You can only approve requests from your own department (' . $user->department . ').');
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
                    $fcUsers = User::where('role', 'Financial Controller')
                        ->whereNotNull('email')
                        ->where('email', '!=', '')
                        ->get();

                    foreach ($fcUsers as $fcUser) {
                        Mail::to($fcUser->email)->send(new ApprovalNotificationMail($item, 'Financial Controller', 'approved by the Head of Department (HOD)', $fcUser->name, $fcUser->gender));
                    }
                }
            } catch (\Exception $e) {
                Log::error('Gagal mengirim email persetujuan: ' . $e->getMessage());
            }
        }

        return redirect()->route('entertainment.show', $item->id)
            ->with('success', 'Document status updated to: ' . $item->status);
    }

    public function reject(Request $request, $id)
    {
        $item = EntertainmentRequest::findOrFail($id);
        $user = auth()->user();

        $approvers = ['Head of Department', 'Financial Controller', 'General Manager', 'Admin'];
        if (!in_array($user->role, $approvers)) {
            return redirect()->route('entertainment.show', $item->id)
                ->with('error', 'Only authorized personnel can reject this request.');
        }

        if ($user->role === 'Head of Department' && $user->department !== $item->department) {
            return redirect()->route('entertainment.show', $item->id)
                ->with('error', 'You can only reject requests from your own department (' . $user->department . ').');
        }

        if (in_array($item->status, ['Authorized', 'Rejected'])) {
            return redirect()->route('entertainment.show', $item->id)
                ->with('error', 'This request has already been finalized and cannot be rejected.');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:10',
        ]);

        $item->status = 'Rejected';
        $item->rejection_reason = $validated['rejection_reason'];
        $item->save();

        return redirect()->route('entertainment.show', $item->id)
            ->with('error', 'Request rejected. Reason: ' . $validated['rejection_reason']);
    }

    // ==========================================
    // FITUR REPORT & EXPORT EXCEL
    // ==========================================

    public function report(Request $request)
    {
        $user = auth()->user();
        $isGlobalViewer = in_array($user->role, ['Financial Controller', 'General Manager', 'Admin']);

        $statuses = ['Pending', 'Acknowledged', 'Approved', 'Authorized', 'Rejected'];

        if ($isGlobalViewer) {
            $departments = EntertainmentRequest::select('department')
                ->whereNotNull('department')
                ->where('department', '!=', '')
                ->distinct()
                ->pluck('department');
            $selectedDepartment = $request->input('department');
        } else {
            $departments = collect([$user->department])->filter();
            $selectedDepartment = $user->department;
        }

        $filters = [
            'status'     => $request->input('status'),
            'start_date' => $request->input('start_date'),
            'end_date'   => $request->input('end_date'),
            'department' => $selectedDepartment,
        ];

        $query = EntertainmentRequest::with(['user']);

        if (!$isGlobalViewer) {
            $query->where('department', $user->department);
        } elseif (!empty($filters['department'])) {
            $query->where('department', $filters['department']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['start_date'])) {
            $query->whereDate('request_date', '>=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $query->whereDate('request_date', '<=', $filters['end_date']);
        }

        $stats = [
            'total'        => (clone $query)->whereIn('status', ['Pending', 'Acknowledged', 'Approved'])->count(),
            'pending'      => (clone $query)->where('status', 'Pending')->count(),
            'acknowledged' => (clone $query)->where('status', 'Acknowledged')->count(),
            'approved'     => (clone $query)->whereIn('status', ['Approved', 'Authorized'])->count(),
            'rejected'     => (clone $query)->where('status', 'Rejected')->count(),
        ];

        // 10 data per halaman dengan query string tetap terjaga
        $requests = $query->orderBy('request_date', 'desc')->paginate(10)->withQueryString();

        return view('entertainment.report', compact('statuses', 'departments', 'filters', 'requests', 'stats', 'isGlobalViewer'));
    }

    public function export(Request $request)
    {
        $user = auth()->user();
        $isGlobalViewer = in_array($user->role, ['Financial Controller', 'General Manager', 'Admin']);

        $filters = [
            'status'     => $request->input('status'),
            'start_date' => $request->input('start_date'),
            'end_date'   => $request->input('end_date'),
            'department' => $isGlobalViewer ? $request->input('department') : $user->department,
        ];

        $filename = 'Laporan_Entertainment_' . date('Y-m-d_His') . '.xlsx';
        return Excel::download(new EntertainmentRequestsExport($filters), $filename);
    }
}