<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Transaction;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        // Ambil history dari session (jika ada session_key) atau dari customer
        $sessionKey = $request->session()->getId();

        $transactions = Transaction::where('session_key', $sessionKey)
            ->with('items')
            ->orderByDesc('created_at')
            ->get();

        return view('guest.history', [
            'transactions' => $transactions,
        ]);
    }

    public function data(Request $request)
    {
        $sessionKey = $request->session()->getId();

        $transactions = Transaction::where('session_key', $sessionKey)
            ->orderByDesc('created_at')
            ->get(['invoice_code', 'status', 'total_amount', 'created_at']);

        return response()->json($transactions->map(function ($transaction) {
            return [
                'invoice_code' => $transaction->invoice_code,
                'status' => $transaction->status,
                'status_label' => $transaction->status === 'approved'
                    ? 'Disetujui'
                    : ($transaction->status === 'cancelled' ? 'Dibatalkan' : 'Pending'),
                'total_amount' => (float) $transaction->total_amount,
                'created_at' => $transaction->created_at ? $transaction->created_at->toISOString() : null,
                'invoice_url' => route('guest.invoice', $transaction->invoice_code, false),
                'pdf_url' => route('guest.invoice.pdf', $transaction->invoice_code, false),
            ];
        }));
    }

    public function show(Request $request, $invoiceCode)
    {
        // Invoice bisa dibuka langsung dengan kode pemesanan (tanpa bergantung session)
        $transaction = Transaction::where('invoice_code', $invoiceCode)
            ->with('items')
            ->firstOrFail();

        return view('guest.invoice', [
            'transaction' => $transaction,
        ]);
    }

    public function cancel(Request $request, $invoiceCode)
    {
        $transaction = Transaction::where('invoice_code', $invoiceCode)->firstOrFail();

        if ($transaction->status !== 'pending') {
            return response()->json([
                'message' => 'Pesanan ini tidak bisa dibatalkan.',
            ], 422);
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($transaction) {
            Booking::where('transaction_id', $transaction->id)->delete();
            $transaction->items()->delete();
            $transaction->delete();
        });

        return response()->json([
            'message' => 'Pesanan berhasil dibatalkan.',
        ]);
    }
}
