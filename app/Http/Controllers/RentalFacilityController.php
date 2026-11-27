<?php

namespace App\Http\Controllers;

use App\Models\RentalFacility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RentalFacilityController extends Controller
{
    /**
     * Show the rental facilities master data page.
     */
    public function index(): View
    {
        return view('master.rental-facilities', [
            'page_title' => 'Perlengkapan Tambahan',
        ]);
    }

    /**
     * Fetch all rental facilities (AJAX, JSON). Paginated + searchable.
     */
    public function data(Request $request): JsonResponse
    {
        $keyword = trim((string) $request->query('q', ''));

        $facilities = RentalFacility::query()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $like = '%'.$keyword.'%';
                $query->where('item', 'like', $like);
            })
            ->orderBy('item')
            ->paginate(10);

        return response()->json([
            'facilities' => collect($facilities->items())->map(fn (RentalFacility $f) => $this->toArray($f)),
            'current_page' => $facilities->currentPage(),
            'last_page' => $facilities->lastPage(),
            'total' => $facilities->total(),
        ]);
    }

    /**
     * Store a new rental facility (AJAX, JSON).
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'item' => ['required', 'string', 'max:100', 'unique:rental_facilities,item'],
            'price' => ['required', 'numeric', 'min:0'],
            'qty' => ['required', 'numeric', 'min:0'],
        ], [
            'item.required' => 'Nama perlengkapan wajib diisi.',
            'item.unique' => 'Nama perlengkapan sudah ada.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
            'qty.required' => 'Stok wajib diisi.',
            'qty.numeric' => 'Stok harus berupa angka.',
            'qty.min' => 'Stok tidak boleh negatif.',
        ]);

        $facility = RentalFacility::create($data);

        return response()->json([
            'message' => 'Perlengkapan tersimpan.',
            'facility' => $this->toArray($facility),
        ], 201);
    }

    /**
     * Update a rental facility (AJAX, JSON).
     */
    public function update(Request $request, RentalFacility $rentalFacility): JsonResponse
    {
        $data = $request->validate([
            'item' => ['required', 'string', 'max:100', Rule::unique('rental_facilities', 'item')->ignore($rentalFacility->id)],
            'price' => ['required', 'numeric', 'min:0'],
            'qty' => ['required', 'numeric', 'min:0'],
        ], [
            'item.required' => 'Nama perlengkapan wajib diisi.',
            'item.unique' => 'Nama perlengkapan sudah ada.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
            'qty.required' => 'Stok wajib diisi.',
            'qty.numeric' => 'Stok harus berupa angka.',
            'qty.min' => 'Stok tidak boleh negatif.',
        ]);

        $rentalFacility->update($data);

        return response()->json([
            'message' => 'Perlengkapan diperbarui.',
            'facility' => $this->toArray($rentalFacility),
        ]);
    }

    /**
     * Delete a rental facility (AJAX, JSON).
     */
    public function destroy(RentalFacility $rentalFacility): JsonResponse
    {
        $rentalFacility->delete();

        return response()->json(['message' => 'Perlengkapan dihapus.']);
    }

    /**
     * Shape a facility for JSON output.
     *
     * @return array<string, mixed>
     */
    private function toArray(RentalFacility $f): array
    {
        return [
            'id' => $f->id,
            'item' => $f->item,
            'price' => (float) $f->price,
            'qty' => (int) $f->qty,
        ];
    }
}
