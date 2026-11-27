<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\CourtType;
use App\Models\Holiday;
use App\Models\Notification;
use App\Models\OperatingHour;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Show the custom booking calendar (Bahasa Indonesia, no CDN).
     */
    public function index(Request $request): View
    {
        $current = Carbon::now()->startOfMonth();

        if (preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', (string) $request->query('bulan'), $m)) {
            $current = Carbon::createFromDate((int) $m[1], (int) $m[2], 1)->startOfMonth();
        }

        $today = Carbon::today();

        // Build the month grid: full weeks (Monday..Sunday) covering the month.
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

        // Jam operasional dari master data (dipakai untuk daftar jam).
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

        // Hari (1 = Senin ... 7 = Minggu) yang punya jam operasional.
        $openDays = [];
        foreach ($operatingHours as $rule) {
            for ($d = $rule['day_from']; $d <= $rule['day_to']; $d++) {
                $openDays[$d] = true;
            }
        }

        // Tandai tanggal libur & tanggal tutup pada grid bulan yang tampil.
        $holidays = Holiday::all();
        $holidayDates = [];
        $closedDates = [];
        foreach ($weeks as $week) {
            foreach ($week as $day) {
                $holiday = $holidays->first(
                    fn (Holiday $h) => $day->betweenIncluded($h->start_date, $h->end_date ?? $h->start_date)
                );
                if ($holiday) {
                    $holidayDates[$day->format('Y-m-d')] = $holiday->name;
                } elseif (! isset($openDays[$day->dayOfWeekIso])) {
                    $closedDates[$day->format('Y-m-d')] = true;
                }
            }
        }

        return view('booking.calendar', [
            'page_title' => 'Bookingan',
            'current' => $current,
            'today' => $today,
            'weeks' => $weeks,
            'prev' => $current->copy()->subMonth()->format('Y-m'),
            'next' => $current->copy()->addMonth()->format('Y-m'),
            'operatingHours' => $operatingHours,
            'holidayDates' => $holidayDates,
            'closedDates' => $closedDates,
            'courtTypes' => CourtType::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Jadwal untuk pengunjung: hanya tanggal hari ini / depan.
     */
    public function jadwal(Request $request): JsonResponse
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'court_type_id' => ['nullable', 'integer', 'exists:court_types,id'],
        ]);

        return $this->jadwalResponse($data);
    }

    /**
     * Jadwal untuk dashboard admin: boleh melihat tanggal lampau (riwayat).
     */
    public function jadwalAdmin(Request $request): JsonResponse
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'court_type_id' => ['nullable', 'integer', 'exists:court_types,id'],
        ]);

        return $this->jadwalResponse($data);
    }

    private function jadwalResponse(array $data): JsonResponse
    {
        $bookings = Booking::with([
                'customer:id,code,name,phone',
                'courtType:id,name',
                'transaction:id,invoice_code,status,total_amount',
                'transaction.items',
            ])
            ->where('date', $data['tanggal'])
            ->when(
                isset($data['court_type_id']),
                fn ($query) => $query->where('court_type_id', $data['court_type_id'])
            )
            ->orderBy('start_time')
            ->get()
            ->map(fn (Booking $b) => [
                'id' => $b->id,
                'court_type_id' => $b->court_type_id,
                'court' => $b->courtType?->name ?? '-',
                'start' => substr($b->start_time, 0, 5),
                'end' => substr($b->end_time, 0, 5),
                'description' => $b->description,
                'status' => $b->status,
                'invoice_code' => $b->invoice_code ?? $b->transaction?->invoice_code,
                'transaction_id' => $b->transaction_id,
                'transaction_status' => $b->transaction?->status,
                'total_amount' => $b->transaction?->total_amount,
                'items' => $b->transaction
                    ? $b->transaction->items->map(fn ($item) => [
                        'item_type' => $item->item_type,
                        'name' => $item->item_name,
                        'qty' => (int) $item->qty,
                        'unit_price' => (float) $item->unit_price,
                        'subtotal' => (float) $item->subtotal,
                        'notes' => $item->notes,
                    ])->values()->all()
                    : [],
                'customer' => $b->customer ? [
                    'id' => $b->customer->id,
                    'code' => $b->customer->code,
                    'name' => $b->customer->name,
                    'phone' => $b->customer->phone,
                ] : null,
            ]);

        return response()->json([
            'tanggal' => $data['tanggal'],
            'bookings' => $bookings,
        ]);
    }

    /**
     * Store a new booking (AJAX, JSON, no page reload).
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'court_type_id' => ['required', 'integer', 'exists:court_types,id'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'court_type_id.required' => 'Pilih lapangan dulu.',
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

        $booking = Booking::create($data + [
            'created_by' => $request->user()?->id,
        ]);

        Notification::bookingCreated($booking, 'dashboard');

        return response()->json([
            'message' => 'Booking tersimpan.',
            'booking' => [
                'id' => $booking->id,
                'court_type_id' => $booking->court_type_id,
                'start' => substr($booking->start_time, 0, 5),
                'end' => substr($booking->end_time, 0, 5),
                'description' => $booking->description,
            ],
        ], 201);
    }

    /**
     * Update a booking (AJAX, JSON, no page reload).
     */
    public function update(Request $request, Booking $booking): JsonResponse
    {
        $data = $request->validate([
            'court_type_id' => ['required', 'integer', 'exists:court_types,id'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'court_type_id.required' => 'Pilih lapangan dulu.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        // Tolak kalau bentrok dengan booking lain (selain dirinya sendiri, lapangan sama).
        $bentrok = Booking::where('court_type_id', $data['court_type_id'])
            ->where('date', $data['date'])
            ->where('id', '!=', $booking->id)
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->first();

        if ($bentrok) {
            return response()->json([
                'message' => 'Jam sudah dibooking: '
                    .substr($bentrok->start_time, 0, 5).'–'.substr($bentrok->end_time, 0, 5).'.',
            ], 422);
        }

        $booking->update($data);

        return response()->json([
            'message' => 'Booking diperbarui.',
            'booking' => [
                'id' => $booking->id,
                'court_type_id' => $booking->court_type_id,
                'start' => substr($booking->start_time, 0, 5),
                'end' => substr($booking->end_time, 0, 5),
                'description' => $booking->description,
            ],
        ]);
    }

    /**
     * Ubah status booking (dan transaksi terkait) dari dashboard admin.
     */
    public function updateStatus(Request $request, Booking $booking): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,cancelled'],
        ]);

        $booking->update(['status' => $data['status']]);

        if ($booking->transaction) {
            $booking->transaction->update(['status' => $data['status']]);
        }

        $label = $data['status'] === 'approved'
            ? 'Disetujui'
            : ($data['status'] === 'cancelled' ? 'Dibatalkan' : 'Pending');

        return response()->json([
            'message' => 'Status booking: ' . $label . '.',
            'status' => $data['status'],
            'status_label' => $label,
        ]);
    }

    /**
     * Delete a booking (AJAX, JSON, no page reload).
     */
    public function destroy(Booking $booking): JsonResponse
    {
        $booking->delete();

        return response()->json(['message' => 'Booking dihapus.']);
    }
}
