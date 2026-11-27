<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Transaction;
use Carbon\Carbon;
use Fpdf\Fpdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Halaman laporan / riwayat transaksi (AJAX, tanpa reload).
     */
    public function index(): View
    {
        return view('transactions.index', [
            'page_title' => 'Riwayat Transaksi',
        ]);
    }

    /**
     * Data transaksi untuk tabel: filter tanggal, status, dan pencarian invoice/customer.
     */
    public function data(Request $request): JsonResponse
    {
        $filters = $request->validate($this->filterRules());
        $transactions = $this->filteredQuery($filters)
            ->orderByDesc('created_at')
            ->paginate(10);

        return response()->json([
            'transactions' => collect($transactions->items())->map(fn (Transaction $t) => $this->toRow($t)),
            'current_page' => $transactions->currentPage(),
            'last_page' => $transactions->lastPage(),
            'total' => $transactions->total(),
        ]);
    }

    /**
     * Detail lengkap satu transaksi: item yang dipesan + jadwal booking.
     */
    public function show(Transaction $transaction): JsonResponse
    {
        $transaction->load([
            'customer:id,code,name,phone',
            'items',
            'bookings.courtType:id,name',
        ]);

        return response()->json([
            'transaction' => $this->toDetail($transaction),
        ]);
    }

    /**
     * Ubah status transaksi dan semua booking terkait.
     */
    public function updateStatus(Request $request, Transaction $transaction): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,cancelled'],
        ]);

        $transaction->update(['status' => $data['status']]);
        Booking::where('transaction_id', $transaction->id)->update(['status' => $data['status']]);

        return response()->json([
            'message' => 'Status transaksi: ' . $this->statusLabel($data['status']) . '.',
            'status' => $data['status'],
            'status_label' => $this->statusLabel($data['status']),
        ]);
    }

    /**
     * Cetak laporan PDF sesuai filter yang sedang dipakai.
     */
    public function report(Request $request): Response
    {
        $filters = $request->validate($this->filterRules());
        $rows = $this->filteredQuery($filters)->orderByDesc('created_at')->get();

        $pdf = new Fpdf('L', 'mm', 'A4');
        $pdf->SetMargins(12, 12, 12);
        $pdf->SetAutoPageBreak(true, 16);
        $pdf->AddPage();

        $hijau = [29, 68, 46];
        $abu = [110, 110, 110];

        $logo = public_path('client/assets/images/seratus-logo-wide.png');
        if (is_file($logo)) {
            $pdf->Image($logo, 12, 10, 50);
        }
        $pdf->SetFont('Helvetica', 'B', 17);
        $pdf->SetTextColor(...$hijau);
        $pdf->Cell(0, 9, $this->txt('LAPORAN RIWAYAT TRANSAKSI'), 0, 1, 'R');
        $pdf->SetFont('Helvetica', '', 9);
        $pdf->SetTextColor(...$abu);
        $pdf->Cell(0, 6, $this->txt('Seratus Padel'), 0, 1, 'R');
        $pdf->SetDrawColor(...$hijau);
        $pdf->SetLineWidth(0.6);
        $pdf->Line(12, 31, 285, 31);
        // Beri jarak setelah garis header supaya baris filter tidak mepet.
        $pdf->SetY(35);

        $filterText = 'Filter: '
            . 'Tanggal ' . ($filters['from'] ?? '-') . ' s/d ' . ($filters['to'] ?? '-')
            . ' | Status ' . (!empty($filters['status']) ? $this->statusLabel($filters['status']) : 'Semua')
            . ' | Cari ' . (!empty($filters['q']) ? $filters['q'] : '-');
        $pdf->SetFont('Helvetica', '', 9);
        $pdf->SetTextColor(...$abu);
        $pdf->Cell(0, 6, $this->txt($filterText), 0, 1, 'L');
        $pdf->Ln(4);

        $pdf->SetFillColor(...$hijau);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Helvetica', 'B', 9);
        $pdf->Cell(10, 9, $this->txt('No'), 1, 0, 'C', true);
        $pdf->Cell(45, 9, $this->txt('Invoice'), 1, 0, 'L', true);
        $pdf->Cell(40, 9, $this->txt('Tanggal'), 1, 0, 'L', true);
        $pdf->Cell(68, 9, $this->txt('Customer'), 1, 0, 'L', true);
        $pdf->Cell(28, 9, $this->txt('Status'), 1, 0, 'C', true);
        $pdf->Cell(20, 9, $this->txt('Item'), 1, 0, 'C', true);
        $pdf->Cell(42, 9, $this->txt('Total'), 1, 1, 'R', true);

        $pdf->SetFont('Helvetica', '', 9);
        $pdf->SetTextColor(39, 39, 39);
        $grandTotal = 0;
        $no = 1;
        foreach ($rows as $t) {
            $grandTotal += (float) $t->total_amount;
            $pdf->Cell(10, 8, (string) $no++, 1, 0, 'C');
            $pdf->Cell(45, 8, $this->txt(mb_substr($t->invoice_code, 0, 28)), 1, 0, 'L');
            $pdf->Cell(40, 8, $this->txt($t->created_at->locale('id')->translatedFormat('d M Y H:i')), 1, 0, 'L');
            $pdf->Cell(68, 8, $this->txt(mb_substr($t->customer->name ?? '-', 0, 45)), 1, 0, 'L');
            $pdf->Cell(28, 8, $this->txt($this->statusLabel($t->status)), 1, 0, 'C');
            $pdf->Cell(20, 8, (string) $t->items->count(), 1, 0, 'C');
            $pdf->Cell(42, 8, 'Rp ' . number_format($t->total_amount, 0, ',', '.'), 1, 1, 'R');
        }

        if ($rows->isEmpty()) {
            $pdf->Cell(253, 8, $this->txt('Tidak ada transaksi sesuai filter.'), 1, 1, 'C');
        }

        $pdf->SetFillColor(238, 244, 239);
        $pdf->SetFont('Helvetica', 'B', 10);
        $pdf->SetTextColor(...$hijau);
        $pdf->Cell(211, 9, $this->txt('Total (' . $rows->count() . ' transaksi)'), 0, 0, 'R', true);
        $pdf->Cell(42, 9, 'Rp ' . number_format($grandTotal, 0, ',', '.'), 0, 1, 'R', true);

        $pdf->Ln(6);
        $pdf->SetFont('Helvetica', '', 8);
        $pdf->SetTextColor(...$abu);
        $pdf->Cell(0, 6, $this->txt('Copyright Seratus Padel 2026'), 0, 1, 'C');

        return response($pdf->Output('S'), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="Laporan-Transaksi-' . date('Ymd') . '.pdf"')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }

    /**
     * Aturan filter yang dipakai bersama tabel dan PDF.
     */
    private function filterRules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
            'status' => ['nullable', 'in:pending,approved,cancelled'],
        ];
    }

    private function filteredQuery(array $filters)
    {
        $keyword = trim((string) ($filters['q'] ?? ''));
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;
        $status = $filters['status'] ?? null;

        return Transaction::query()
            ->with([
                'customer:id,code,name,phone',
                'items',
                'bookings.courtType:id,name',
            ])
            ->when($keyword !== '', function ($query) use ($keyword) {
                $like = '%' . $keyword . '%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('invoice_code', 'like', $like)
                        ->orWhereHas('customer', function ($customer) use ($like) {
                            $customer->where('name', 'like', $like)
                                ->orWhere('code', 'like', $like)
                                ->orWhere('phone', 'like', $like);
                        });
                });
            })
            ->when(!empty($status), fn ($query) => $query->where('status', $status))
            ->when(!empty($from), fn ($query) => $query->whereDate('created_at', '>=', $from))
            ->when(!empty($to), fn ($query) => $query->whereDate('created_at', '<=', $to));
    }

    private function statusLabel(string $status): string
    {
        return $status === 'approved' ? 'Disetujui'
            : ($status === 'cancelled' ? 'Dibatalkan' : 'Pending');
    }

    private function rupiah($value): string
    {
        return 'Rp ' . number_format((float) $value, 0, ',', '.');
    }

    private function toRow(Transaction $t): array
    {
        return [
            'id' => $t->id,
            'invoice_code' => $t->invoice_code,
            'created_at' => $t->created_at->locale('id')->translatedFormat('d F Y H:i'),
            'customer_name' => $t->customer->name ?? '-',
            'customer_code' => $t->customer->code ?? '-',
            'customer_phone' => $t->customer->phone ?? '-',
            'status' => $t->status,
            'status_label' => $this->statusLabel($t->status),
            'items_count' => $t->items->count(),
            'bookings_count' => $t->bookings->count(),
            'total_amount' => $this->rupiah($t->total_amount),
        ];
    }

    private function toDetail(Transaction $t): array
    {
        $typeLabels = [
            'court' => 'Lapangan',
            'rental' => 'Perlengkapan',
            'menu' => 'Menu / Cafe',
        ];

        return [
            'id' => $t->id,
            'invoice_code' => $t->invoice_code,
            'created_at' => $t->created_at->locale('id')->translatedFormat('l, d F Y H:i'),
            'status' => $t->status,
            'status_label' => $this->statusLabel($t->status),
            'customer' => $t->customer ? [
                'name' => $t->customer->name,
                'code' => $t->customer->code,
                'phone' => $t->customer->phone ?: '-',
            ] : [
                'name' => '-',
                'code' => '-',
                'phone' => '-',
            ],
            'total_amount' => $this->rupiah($t->total_amount),
            'notes' => $t->notes ?: '-',
            'items' => $t->items->map(function ($item) use ($typeLabels) {
                return [
                    'type_label' => $typeLabels[$item->item_type] ?? ucfirst((string) $item->item_type),
                    'name' => $item->item_name,
                    'qty' => (int) $item->qty,
                    'unit_price' => $this->rupiah($item->unit_price),
                    'subtotal' => $this->rupiah($item->subtotal),
                    'schedule' => $this->scheduleFromNotes($item->notes),
                ];
            })->values()->all(),
            'bookings' => $t->bookings->map(function (Booking $b) {
                return [
                    'date' => $b->date->locale('id')->translatedFormat('l, d F Y'),
                    'time' => substr($b->start_time, 0, 5) . ' – ' . substr($b->end_time, 0, 5),
                    'court' => $b->courtType?->name ?? '-',
                    'status_label' => $this->statusLabel($b->status),
                ];
            })->values()->all(),
        ];
    }

    /**
     * Notes item court berformat "Y-m-d|start|end".
     */
    private function scheduleFromNotes(?string $notes): string
    {
        if (!$notes) {
            return '-';
        }

        $parts = explode('|', $notes);
        if (count($parts) !== 3) {
            return $notes;
        }

        try {
            $date = Carbon::parse($parts[0])->locale('id')->translatedFormat('l, d F Y');
        } catch (\Throwable $e) {
            $date = $parts[0];
        }

        return $date . ' | ' . $parts[1] . ' – ' . $parts[2];
    }

    private function txt(string $value): string
    {
        $converted = iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $value);

        return $converted === false ? '' : $converted;
    }
}
