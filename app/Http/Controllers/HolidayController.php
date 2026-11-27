<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    /**
     * Fetch all holidays (AJAX, JSON).
     */
    public function data(): JsonResponse
    {
        $holidays = Holiday::orderBy('start_date')
            ->get()
            ->map(fn (Holiday $h) => [
                'id' => $h->id,
                'start_date' => $h->start_date?->format('Y-m-d'),
                'end_date' => $h->end_date?->format('Y-m-d'),
                'date_label' => $h->dateRangeLabel(),
                'name' => $h->name,
            ]);

        return response()->json(['holidays' => $holidays]);
    }

    /**
     * Store a new holiday (AJAX, JSON).
     */
    public function store(Request $request): JsonResponse
    {
        $data = $this->validateHoliday($request);

        $holiday = Holiday::create($data);

        return response()->json([
            'message' => 'Hari libur tersimpan.',
            'holiday' => $this->toArray($holiday),
        ], 201);
    }

    /**
     * Update a holiday (AJAX, JSON).
     */
    public function update(Request $request, Holiday $holiday): JsonResponse
    {
        $data = $this->validateHoliday($request);

        $holiday->update($data);

        return response()->json([
            'message' => 'Hari libur diperbarui.',
            'holiday' => $this->toArray($holiday),
        ]);
    }

    /**
     * Delete a holiday (AJAX, JSON).
     */
    public function destroy(Holiday $holiday): JsonResponse
    {
        $holiday->delete();

        return response()->json(['message' => 'Hari libur dihapus.']);
    }

    /**
     * Validate a holiday payload.
     *
     * @return array<string, mixed>
     */
    private function validateHoliday(Request $request): array
    {
        return $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'name' => ['required', 'string', 'max:100'],
        ], [
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date' => 'Format tanggal mulai tidak valid.',
            'end_date.date' => 'Format tanggal selesai tidak valid.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'name.required' => 'Nama hari libur wajib diisi.',
        ]);
    }

    /**
     * Shape a holiday for JSON output.
     *
     * @return array<string, mixed>
     */
    private function toArray(Holiday $holiday): array
    {
        return [
            'id' => $holiday->id,
            'start_date' => $holiday->start_date?->format('Y-m-d'),
            'end_date' => $holiday->end_date?->format('Y-m-d'),
            'date_label' => $holiday->dateRangeLabel(),
            'name' => $holiday->name,
        ];
    }
}
