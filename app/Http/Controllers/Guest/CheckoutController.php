<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Notification;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_type' => ['required', 'string', 'in:court,rental,menu'],
            'items.*.item_id' => ['required', 'integer'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.subtotal' => ['required', 'numeric', 'min:0'],
            'items.*.notes' => ['nullable', 'string'],
        ]);

        $items = $data['items'];
        $total = array_sum(array_column($items, 'subtotal'));

        // Validasi court booking tidak bentrok (jika ada item court)
        $courtItems = array_filter($items, fn ($i) => $i['item_type'] === 'court');
        foreach ($courtItems as $courtItem) {
            $notes = $courtItem['notes'] ?? null;
            if (!$notes) continue;
            $parts = explode('|', $notes);
            if (count($parts) !== 3) continue;
            [$bookDate, $startTime, $endTime] = $parts;
            $bentrok = Booking::where('court_type_id', $courtItem['item_id'])
                ->where('date', $bookDate)
                ->where('start_time', '<', $endTime)
                ->where('end_time', '>', $startTime)
                ->first();
            if ($bentrok) {
                return response()->json([
                    'message' => 'Jam ' . $startTime . '–' . $endTime . ' sudah dibooking.',
                ], 422);
            }
        }

        // Ambil atau buat customer
        $phone = trim((string) ($data['telepon'] ?? ''));
        $customer = null;
        if ($phone !== '') {
            $customer = Customer::where('phone', $phone)->first();
        }
        if (!$customer) {
            $customer = Customer::create([
                'code' => 'TMP-' . Str::upper(Str::random(10)),
                'name' => $data['nama'],
                'phone' => $phone,
            ]);
            $customer->update([
                'code' => 'CUST-' . str_pad((string) $customer->id, 4, '0', STR_PAD_LEFT),
            ]);
        }

        $invoiceCode = 'INV-' . date('Ymd') . '-' . str_pad((string) rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        $sessionKey = $request->session()->getId();

        $notified = false;
        DB::transaction(function () use ($data, $customer, $items, $total, $invoiceCode, $sessionKey, &$notified) {
            // Buat transaksi header
            $transaction = Transaction::create([
                'invoice_code' => $invoiceCode,
                'customer_id' => $customer->id,
                'session_key' => $sessionKey,
                'total_amount' => $total,
                'status' => 'pending',
                'notes' => null,
            ]);

            foreach ($items as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'item_type' => $item['item_type'],
                    'item_id' => $item['item_id'],
                    'qty' => $item['qty'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                    'notes' => $item['notes'] ?? null,
                ]);

                // Jika item court, buat booking juga
                if ($item['item_type'] === 'court' && !empty($item['notes'])) {
                    $parts = explode('|', $item['notes']);
                    if (count($parts) === 3) {
                        $booking = Booking::create([
                            'court_type_id' => $item['item_id'],
                            'customer_id' => $customer->id,
                            'date' => $parts[0],
                            'start_time' => $parts[1],
                            'end_time' => $parts[2],
                            'status' => 'pending',
                            'invoice_code' => $invoiceCode,
                            'transaction_id' => $transaction->id,
                            'created_by' => null,
                            'description' => 'Booking dari guest',
                        ]);

                        // Satu notifikasi per checkout, walaupun ada beberapa item court.
                        if (! $notified) {
                            Notification::bookingCreated($booking, 'guest');
                            $notified = true;
                        }
                    }
                }
            }
        });

        return response()->json([
            'message' => 'Pesanan berhasil dibuat. Silakan kunjungi kasir dengan kode pemesanan ini.',
            'invoice_code' => $invoiceCode,
            'kode_pemesanan' => $invoiceCode,
            'total' => $total,
            'customer' => [
                'id' => $customer->id,
                'code' => $customer->code,
                'name' => $customer->name,
                'phone' => $customer->phone,
            ],
        ], 201);
    }
}
