<?php

namespace App\Exports;

use App\Models\EntertainmentRequest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class EntertainmentRequestsExport implements FromCollection, WithHeadings, WithMapping, WithTitle, WithColumnWidths, WithEvents
{
    protected $filters;
    protected $data;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = EntertainmentRequest::with(['user']);

        if (!empty($this->filters['status']))     $query->where('status', $this->filters['status']);
        if (!empty($this->filters['department'])) $query->where('department', $this->filters['department']);
        if (!empty($this->filters['start_date'])) $query->whereDate('request_date', '>=', $this->filters['start_date']);
        if (!empty($this->filters['end_date']))   $query->whereDate('request_date', '<=', $this->filters['end_date']);

        $this->data = $query->orderBy('request_date', 'desc')->get();
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'No. Dokumen', 'Tanggal Pengajuan', 'Company/Client', 'Guest Name', 'Department',
            'No. of Person', 'Date/Time Event', 'Place', 'Entertainer', 'Purpose',
            'Expected Revenue', 'YTD Revenue', 'Last Year Revenue', 'Status', 'Dibuat Oleh',
            'Acknowledged At', 'Approved At', 'Authorized At', 'Rejection Reason',
        ];
    }

    /**
     * Sanitize cell value to prevent CSV / Excel formula injection (CWE-1236).
     * Neutralizes dangerous leading formula characters (=, +, -, @, \t, \r).
     */
    protected function sanitizeCell($value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        $str = (string) $value;
        if (preg_match('/^[\=\+\-\@\t\r]/', $str)) {
            return "'" . $str;
        }

        return $str;
    }

    public function map($request): array
    {
        return [
            $this->sanitizeCell($request->request_no),
            \Carbon\Carbon::parse($request->request_date)->format('d M Y'),
            $this->sanitizeCell($request->company),
            $this->sanitizeCell($request->guest_name),
            $this->sanitizeCell($request->department),
            $request->no_person,
            \Carbon\Carbon::parse($request->date)->format('d M Y') . ' / ' . ($request->time ?? '-') . ' WIB',
            $this->sanitizeCell($request->place),
            $this->sanitizeCell($request->entertainer ?? '-'),
            $this->sanitizeCell($request->purpose),
            (float) ($request->expected_revenue ?? 0),
            (float) ($request->ytd_revenue ?? 0),
            (float) ($request->last_year_revenue ?? 0),
            $request->status,
            $this->sanitizeCell($request->user->name ?? '-'),
            $request->acknowledged_at ? $request->acknowledged_at->format('d M Y H:i') . ' WIB' : '-',
            $request->approved_at ? $request->approved_at->format('d M Y H:i') . ' WIB' : '-',
            $request->authorized_at ? $request->authorized_at->format('d M Y H:i') . ' WIB' : '-',
            $this->sanitizeCell($request->rejection_reason ?? '-'),
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 24, 'B' => 16, 'C' => 24, 'D' => 16, 'E' => 14,
            'F' => 12, 'G' => 22, 'H' => 16, 'I' => 16, 'J' => 30,
            'K' => 18, 'L' => 18, 'M' => 18, 'N' => 14, 'O' => 20,
            'P' => 18, 'Q' => 18, 'R' => 18, 'S' => 32,
        ];
    }

    public function title(): string
    {
        return 'Laporan Entertainment';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet   = $event->sheet->getDelegate();
                $count   = $this->data ? count($this->data) : 0;
                $lastRow = 5 + $count;
                $lastCol = 'S';

                // Geser heading & data ke bawah 4 baris untuk ruang judul
                $sheet->insertNewRowBefore(1, 4);

                // ========== BLOK JUDUL ==========
                $sheet->mergeCells('A1:S1');
                $sheet->setCellValue('A1', 'HOTEL GRAN MAHAKAM');
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 18, 'color' => ['rgb' => '1F3864']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->mergeCells('A2:S2');
                $sheet->setCellValue('A2', 'Laporan Entertainment Request');
                $sheet->getStyle('A2')->applyFromArray([
                    'font'      => ['size' => 13, 'color' => ['rgb' => '555555']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->mergeCells('A3:S3');
                $sheet->setCellValue('A3', 'Dicetak pada: ' . now()->format('d M Y H:i') . ' WIB' . $this->filterSummary());
                $sheet->getStyle('A3')->applyFromArray([
                    'font'      => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '888888']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // ========== HEADER TABEL (baris 5) ==========
                $sheet->getStyle("A5:{$lastCol}5")->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 11, 'color' => ['rgb' => 'FFFFFF']],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F3864']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                    'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '999999']]],
                ]);
                for ($r = 6; $r <= $lastRow; $r++) {
                        $sheet->getRowDimension($r)->setRowHeight(22);
                    }

                // ========== DATA (baris 6 dst) ==========
                if ($count > 0) {
                    // Border semua sel data
                    $sheet->getStyle("A6:{$lastCol}{$lastRow}")->applyFromArray([
                        'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CCCCCC']]],
                        'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                    ]);

                    // Zebra stripe (selang-seling)
                    for ($r = 6; $r <= $lastRow; $r++) {
                        if ($r % 2 === 0) {
                            $sheet->getStyle("A{$r}:{$lastCol}{$r}")->getFill()
                                ->setFillType(Fill::FILL_SOLID)
                                ->getStartColor()->setRGB('F2F6FC');
                        }
                    }

                    // Format Rupiah asli (angka bisa di-SUM)
                    $sheet->getStyle("K6:M{$lastRow}")
                        ->getNumberFormat()->setFormatCode('"Rp "#,##0');

                    // Rata tengah untuk kolom angka & status
                    $sheet->getStyle("F6:F{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("N6:N{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    // Warna badge sesuai status
                    $statusColors = [
                        'Pending'      => ['FFF3CD', '856404'],
                        'Acknowledged' => ['D1ECF1', '0C5460'],
                        'Approved'     => ['D4EDDA', '155724'],
                        'Authorized'   => ['E2D9F3', '432874'],
                        'Rejected'     => ['F8D7DA', '721C24'],
                    ];
                    $i = 0;
                    foreach ($this->data as $row) {
                        $r = 6 + $i;
                        if (isset($statusColors[$row->status])) {
                            $sheet->getStyle("N{$r}")->applyFromArray([
                                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $statusColors[$row->status][0]]],
                                'font' => ['bold' => true, 'color' => ['rgb' => $statusColors[$row->status][1]]],
                            ]);
                        }
                        $i++;
                    }

                    // Auto-filter agar bisa difilter langsung di Excel
                    $sheet->setAutoFilter("A5:{$lastCol}{$lastRow}");
                }

                // Freeze pane: header tetap terlihat saat scroll
                $sheet->freezePane('A6');

                // Setup print: landscape A4
                $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
                $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);
            },
        ];
    }

    protected function filterSummary(): string
    {
        $parts = [];
        if (!empty($this->filters['status']))     $parts[] = 'Status: ' . $this->filters['status'];
        if (!empty($this->filters['department'])) $parts[] = 'Department: ' . $this->filters['department'];
        if (!empty($this->filters['start_date'])) $parts[] = 'Dari: ' . \Carbon\Carbon::parse($this->filters['start_date'])->format('d M Y');
        if (!empty($this->filters['end_date']))   $parts[] = 'Sampai: ' . \Carbon\Carbon::parse($this->filters['end_date'])->format('d M Y');

        return $parts ? ' (' . implode(', ', $parts) . ')' : ' (Semua Data)';
    }

    
}