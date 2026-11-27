<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\CourtType;
use App\Models\Customer;
use App\Models\Holiday;
use App\Models\Notification;
use App\Models\OperatingHour;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GuestController extends Controller
{
    /**
     * Halaman landing untuk pengunjung (tanpa login).
     */
    public function index(Request $request): View
    {
        $today = Carbon::today();

        $current = Carbon::now()->startOfMonth();
        if (preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', (string) $request->query('bulan'), $m)) {
            $current = Carbon::createFromDate((int) $m[1], (int) $m[2], 1)->startOfMonth();
        }

        // Grid bulan penuh (Senin – Minggu), sama seperti kalender admin.
        $cursor = $current->copy()->startOfWeek();
        $end = $current->copy()->endOfMonth()->endOfWeek();
        $weeks = [];
        while ($cursor->lte($end)) {
            $week = [];
            for ($i = 0; $i < 7; $i++) {
                $week[] = $cursor->copy();
                $cursor->addDay();
            }
            $weeks[] = $week;
        }

        $operatingHours = OperatingHour::orderBy('day_from')
            ->orderBy('open_time')
            ->get()
            ->map(fn (OperatingHour $h) => [
                'day_from' => $h->day_from,
                'day_to' => $h->day_to,
                'open_time' => $h->openTimeLabel(),
                'close_time' => $h->closeTimeLabel(),
            ])
            ->values();

        $openDays = [];
        foreach ($operatingHours as $rule) {
            for ($d = $rule['day_from']; $d <= $rule['day_to']; $d++) {
                $openDays[$d] = true;
            }
        }

        // Tandai hari libur & hari tutup pada grid bulan yang tampil.
        $holidays = Holiday::all();
        $holidayDates = [];
        $closedDates = [];
        foreach ($weeks as $week) {
            foreach ($week as $day) {
                $key = $day->format('Y-m-d');
                $holiday = $holidays->first(
                    fn (Holiday $h) => $day->betweenIncluded($h->start_date, $h->end_date ?? $h->start_date)
                );
                if ($holiday) {
                    $holidayDates[$key] = $holiday->name;
                } elseif (! isset($openDays[$day->dayOfWeekIso])) {
                    $closedDates[$key] = true;
                }
            }
        }

        return view('client.index', [
            'page_title' => 'Booking Lapangan',
            'current' => $current,
            'today' => $today,
            'weeks' => $weeks,
            'prev' => $current->copy()->subMonth()->format('Y-m'),
            'next' => $current->copy()->addMonth()->format('Y-m'),
            'operatingHours' => $operatingHours,
            'holidayDates' => $holidayDates,
            'closedDates' => $closedDates,
            'courtTypes' => CourtType::orderBy('name')->get(['id', 'name', 'price_per_hour']),
            'histories' => Transaction::where('session_key', $request->session()->getId())
                ->orderByDesc('created_at')
                ->get(['invoice_code', 'status', 'total_amount', 'created_at'])
                ->map(function (Transaction $transaction) {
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
                }),
        ]);
    }

    /**
     * Jadwal booking per tanggal & lapangan (AJAX, tanpa login).
     */
    public function jadwal(Request $request): JsonResponse
    {
        return (new BookingController())->jadwal($request);
    }

    /**
     * Buat booking dari pengunjung (AJAX, tanpa login).
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'court_type_id' => ['required', 'integer', 'exists:court_types,id'],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama.required' => 'Nama pemesan wajib diisi.',
            'court_type_id.required' => 'Pilih lapangan dulu.',
            'date.after_or_equal' => 'Tanggal tidak boleh di masa lalu.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        // Tolak kalau bentrok dengan booking lain di tanggal & lapangan yang sama.
        $bentrok = Booking::where('court_type_id', $data['court_type_id'])
            ->where('date', $data['date'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->first();

        if ($bentrok) {
            return response()->json([
                'message' => 'Jam sudah dibooking: '
                    .substr($bentrok->start_time, 0, 5).'–'.substr($bentrok->end_time, 0, 5).'.',
            ], 422);
        }

        $phone = trim((string) ($data['telepon'] ?? ''));
        $customer = $phone !== '' ? Customer::where('phone', $phone)->first() : null;

        if (! $customer) {
            $customer = DB::transaction(function () use ($data, $phone) {
                $customer = Customer::create([
                    'code' => 'TMP-'.Str::upper(Str::random(10)),
                    'name' => $data['nama'],
                    'phone' => $phone,
                ]);

                $customer->update([
                    'code' => 'CUST-'.str_pad((string) $customer->id, 4, '0', STR_PAD_LEFT),
                ]);

                return $customer;
            });
        }

        $booking = Booking::create([
            'court_type_id' => $data['court_type_id'],
            'customer_id' => $customer->id,
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'description' => $data['description'] ?? null,
            'created_by' => null,
        ]);

        Notification::bookingCreated($booking, 'guest');

        return response()->json([
            'message' => 'Booking berhasil. Sampai jumpa di lapangan!',
            'kode' => $customer->code,
            'booking' => [
                'id' => $booking->id,
                'court_type_id' => $booking->court_type_id,
                'start' => substr($booking->start_time, 0, 5),
                'end' => substr($booking->end_time, 0, 5),
                'description' => $booking->description,
            ],
        ], 201);
    }
}
