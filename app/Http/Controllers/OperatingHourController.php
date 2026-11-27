<?php

namespace App\Http\Controllers;

use App\Models\OperatingHour;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OperatingHourController extends Controller
{
    /**
     * Show the master data page for operating hours and holidays.
     */
    public function index(): View
    {
        return view('master.operating-hours', [
            'page_title' => 'Jam Operasional',
            'days' => OperatingHour::DAYS,
        ]);
    }

    /**
     * Fetch all operating hours (AJAX, JSON).
     */
    public function data(): JsonResponse
    {
        $hours = OperatingHour::orderBy('day_from')
            ->orderBy('open_time')
            ->get()
            ->map(fn (OperatingHour $h) => [
                'id' => $h->id,
                'day_from' => $h->day_from,
                'day_to' => $h->day_to,
                'day_label' => $h->dayRangeLabel(),
                'open_time' => $h->openTimeLabel(),
                'close_time' => $h->closeTimeLabel(),
            ]);

        return response()->json(['operatingHours' => $hours]);
    }

    /**
     * Store a new operating hour (AJAX, JSON).
     */
    public function store(Request $request): JsonResponse
    {
        $data = $this->validateHour($request);

        $hour = OperatingHour::create($data);

        return response()->json([
            'message' => 'Jam operasional tersimpan.',
            'operatingHour' => [
                'id' => $hour->id,
                'day_from' => $hour->day_from,
                'day_to' => $hour->day_to,
                'day_label' => $hour->dayRangeLabel(),
                'open_time' => $hour->openTimeLabel(),
                'close_time' => $hour->closeTimeLabel(),
            ],
        ], 201);
    }

    /**
     * Update an operating hour (AJAX, JSON).
     */
    public function update(Request $request, OperatingHour $operatingHour): JsonResponse
    {
        $data = $this->validateHour($request);

        $operatingHour->update($data);

        return response()->json([
            'message' => 'Jam operasional diperbarui.',
            'operatingHour' => [
                'id' => $operatingHour->id,
                'day_from' => $operatingHour->day_from,
                'day_to' => $operatingHour->day_to,
                'day_label' => $operatingHour->dayRangeLabel(),
                'open_time' => $operatingHour->openTimeLabel(),
                'close_time' => $operatingHour->closeTimeLabel(),
            ],
        ]);
    }

    /**
     * Delete an operating hour (AJAX, JSON).
     */
    public function destroy(OperatingHour $operatingHour): JsonResponse
    {
        $operatingHour->delete();

        return response()->json(['message' => 'Jam operasional dihapus.']);
    }

    /**
     * Validate an operating hour payload.
     *
     * @return array<string, mixed>
     */
    private function validateHour(Request $request): array
    {
        return $request->validate([
            'day_from' => ['required', 'integer', 'between:1,7'],
            'day_to' => ['required', 'integer', 'between:1,7', 'gte:day_from'],
            'open_time' => ['required', 'date_format:H:i'],
            'close_time' => ['required', 'date_format:H:i', 'after:open_time'],
        ], [
            'day_from.required' => 'Hari mulai wajib dipilih.',
            'day_to.required' => 'Hari selesai wajib dipilih.',
            'day_to.gte' => 'Hari selesai tidak boleh sebelum hari mulai.',
            'open_time.required' => 'Jam buka wajib diisi.',
            'open_time.date_format' => 'Format jam buka tidak valid.',
            'close_time.required' => 'Jam tutup wajib diisi.',
            'close_time.date_format' => 'Format jam tutup tidak valid.',
            'close_time.after' => 'Jam tutup harus lebih besar dari jam buka.',
        ]);
    }
}
