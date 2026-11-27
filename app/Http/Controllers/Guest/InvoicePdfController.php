<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Fpdf\Fpdf;

class InvoicePdfController extends Controller
{
    public function download(string $invoiceCode)
    {
        $transaction = Transaction::where('invoice_code', $invoiceCode)
            ->with('items', 'customer')
            ->firstOrFail();

        $pdf = new Fpdf('P', 'mm', 'A4');
        $pdf->SetMargins(15, 15, 15);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->AddPage();

        $hijau = [29, 68, 46];
        $abu = [110, 110, 110];

        // Header: logo + judul
        $logo = public_path('client/assets/images/seratus-logo-wide.png');
        if (is_file($logo)) {
            $pdf->Image($logo, 15, 14, 55);
        }
        $pdf->SetFont('Helvetica', 'B', 18);
        $pdf->SetTextColor(...$hijau);
        $pdf->Cell(0, 9, $this->txt('INVOICE PEMESANAN'), 0, 1, 'R');
        $pdf->SetFont('Helvetica', '', 10);
        $pdf->SetTextColor(...$abu);
        $pdf->Cell(0, 6, $this->txt('Seratus Padel'), 0, 1, 'R');
        $pdf->SetDrawColor(...$hijau);
        $pdf->SetLineWidth(0.6);
        $pdf->Line(15, 36, 195, 36);
        $pdf->Ln(6);

        // Informasi pemesanan
        $pdf->SetFont('Helvetica', 'B', 11);
        $pdf->SetTextColor(...$hijau);
        $pdf->Cell(0, 7, $this->txt('Detail Pesanan'), 0, 1, 'L');

        $pdf->SetFont('Helvetica', '', 9);
        $pdf->SetTextColor(...$abu);
        $pdf->Cell(38, 6, $this->txt('Kode Pemesanan'), 0, 0, 'L');
        $pdf->SetTextColor(39, 39, 39);
        $pdf->SetFont('Helvetica', 'B', 11);
        $pdf->Cell(0, 6, $this->txt($transaction->invoice_code), 0, 1, 'L');

        $pdf->SetFont('Helvetica', '', 9);
        $pdf->SetTextColor(...$abu);
        $pdf->Cell(38, 6, $this->txt('Tanggal Pesan'), 0, 0, 'L');
        $pdf->SetTextColor(39, 39, 39);
        $pdf->Cell(0, 6, $this->txt($transaction->created_at->locale('id')->translatedFormat('d F Y')), 0, 1, 'L');

        $pdf->SetTextColor(...$abu);
        $pdf->Cell(38, 6, $this->txt('Nama Pemesan'), 0, 0, 'L');
        $pdf->SetTextColor(39, 39, 39);
        $pdf->Cell(0, 6, $this->txt($transaction->customer->name ?? '-'), 0, 1, 'L');

        $pdf->SetTextColor(...$abu);
        $pdf->Cell(38, 6, $this->txt('Kode Pelanggan'), 0, 0, 'L');
        $pdf->SetTextColor(39, 39, 39);
        $pdf->Cell(0, 6, $this->txt($transaction->customer->code ?? '-'), 0, 1, 'L');

        $pdf->SetTextColor(...$abu);
        $pdf->Cell(38, 6, $this->txt('Status'), 0, 0, 'L');
        $pdf->SetTextColor(...$hijau);
        $pdf->Cell(0, 6, $this->txt(ucfirst($transaction->status)), 0, 1, 'L');
        $pdf->Ln(4);

        // Tabel item
        $pdf->SetFillColor(...$hijau);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Helvetica', 'B', 9);
        $pdf->Cell(95, 9, $this->txt('Item'), 0, 0, 'L', true);
        $pdf->Cell(15, 9, $this->txt('Qty'), 0, 0, 'C', true);
        $pdf->Cell(35, 9, $this->txt('Harga'), 0, 0, 'R', true);
        $pdf->Cell(35, 9, $this->txt('Subtotal'), 0, 1, 'R', true);

        $pdf->SetFont('Helvetica', '', 9);
        $pdf->SetTextColor(39, 39, 39);
        foreach ($transaction->items as $item) {
            $pdf->Cell(95, 8, $this->txt(mb_substr($item->item_name, 0, 58)), 1, 0, 'L');
            $pdf->Cell(15, 8, (string) $item->qty, 1, 0, 'C');
            $pdf->Cell(35, 8, 'Rp ' . number_format($item->unit_price, 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell(35, 8, 'Rp ' . number_format($item->subtotal, 0, ',', '.'), 1, 1, 'R');
        }

        // Total
        $pdf->SetFillColor(238, 244, 239);
        $pdf->SetFont('Helvetica', 'B', 11);
        $pdf->SetTextColor(...$hijau);
        $pdf->Cell(145, 10, $this->txt('Total'), 0, 0, 'R', true);
        $pdf->Cell(35, 10, 'Rp ' . number_format($transaction->total_amount, 0, ',', '.'), 0, 1, 'R', true);
        $pdf->Ln(6);

        // Jadwal main
        $jadwal = $transaction->items->where('item_type', 'court');
        if ($jadwal->isNotEmpty()) {
            $pdf->SetFont('Helvetica', 'B', 11);
            $pdf->Cell(0, 7, $this->txt('Jadwal Main'), 0, 1, 'L');
            $pdf->SetFont('Helvetica', '', 9);
            $pdf->SetTextColor(39, 39, 39);
            foreach ($jadwal as $item) {
                $parts = explode('|', $item->notes ?? '');
                if (count($parts) !== 3) {
                    continue;
                }
                $tanggal = $parts[0];
                try {
                    $tanggal = \Carbon\Carbon::parse($parts[0])->locale('id')->translatedFormat('d F Y');
                } catch (\Throwable $e) {
                    // biarkan tanggal apa adanya
                }
                $pdf->Cell(0, 6, $this->txt($tanggal . '  |  ' . $parts[1] . ' - ' . $parts[2]), 0, 1, 'L');
            }
            $pdf->Ln(4);
        }

        // Catatan
        $pdf->SetFont('Helvetica', '', 9);
        $pdf->SetTextColor(...$abu);
        $pdf->MultiCell(0, 6, $this->txt('Tunjukkan kode pemesanan ini kepada kasir untuk konfirmasi reservasi.'), 0, 'L');
        $pdf->Ln(8);

        // Footer
        $pdf->SetDrawColor(220, 220, 220);
        $pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
        $pdf->SetFont('Helvetica', '', 8);
        $pdf->SetTextColor(...$abu);
        $pdf->Cell(0, 6, $this->txt('Copyright Seratus Padel 2026'), 0, 1, 'C');

        return response($pdf->Output('S'), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="Invoice-' . $transaction->invoice_code . '.pdf"')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }

    private function txt(string $value): string
    {
        $converted = iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $value);

        return $converted === false ? '' : $converted;
    }
}
