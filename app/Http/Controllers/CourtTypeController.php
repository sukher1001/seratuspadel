<?php

namespace App\Http\Controllers;

use App\Models\CourtType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourtTypeController extends Controller
{
    /**
     * Show the court type master data page.
     */
    public function index(): View
    {
        return view('master.court-types', [
            'page_title' => 'Jenis Lapangan',
        ]);
    }

    /**
     * Fetch all court types (AJAX, JSON).
     */
    public function data(): JsonResponse
    {
        $courtTypes = CourtType::orderBy('name')
            ->get()
            ->map(fn (CourtType $c) => [
                'id' => $c->id,
                'name' => $c->name,
                'description' => $c->description,
                'price_per_hour' => $c->price_per_hour,
            ]);

        return response()->json(['courtTypes' => $courtTypes]);
    }

    /**
     * Store a new court type (AJAX, JSON).
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:court_types,name'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price_per_hour' => ['nullable', 'numeric', 'min:0'],
        ], [
            'name.required' => 'Nama jenis lapangan wajib diisi.',
            'name.unique' => 'Nama jenis lapangan sudah ada.',
            'price_per_hour.numeric' => 'Biaya per jam harus berupa angka.',
            'price_per_hour.min' => 'Biaya per jam tidak boleh negatif.',
        ]);

        $courtType = CourtType::create($data);

        return response()->json([
            'message' => 'Jenis lapangan tersimpan.',
            'courtType' => [
                'id' => $courtType->id,
                'name' => $courtType->name,
                'description' => $courtType->description,
                'price_per_hour' => $courtType->price_per_hour,
            ],
        ], 201);
    }

    /**
     * Update a court type (AJAX, JSON).
     */
    public function update(Request $request, CourtType $courtType): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('court_types', 'name')->ignore($courtType->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'price_per_hour' => ['nullable', 'numeric', 'min:0'],
        ], [
            'name.required' => 'Nama jenis lapangan wajib diisi.',
            'name.unique' => 'Nama jenis lapangan sudah ada.',
            'price_per_hour.numeric' => 'Biaya per jam harus berupa angka.',
            'price_per_hour.min' => 'Biaya per jam tidak boleh negatif.',
        ]);

        $courtType->update($data);

        return response()->json([
            'message' => 'Jenis lapangan diperbarui.',
            'courtType' => [
                'id' => $courtType->id,
                'name' => $courtType->name,
                'description' => $courtType->description,
                'price_per_hour' => $courtType->price_per_hour,
            ],
        ]);
    }

    /**
     * Delete a court type (AJAX, JSON).
     */
    public function destroy(CourtType $courtType): JsonResponse
    {
        $courtType->delete();

        return response()->json(['message' => 'Jenis lapangan dihapus.']);
    }
}
