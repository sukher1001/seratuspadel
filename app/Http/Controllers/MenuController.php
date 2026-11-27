<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MenuController extends Controller
{
    /**
     * Show the menu master data page.
     */
    public function index(): View
    {
        return view('master.menus', [
            'page_title' => 'Menu',
        ]);
    }

    /**
     * Fetch menus (AJAX, JSON). Paginated + searchable.
     */
    public function data(Request $request): JsonResponse
    {
        $keyword = trim((string) $request->query('q', ''));

        $menus = Menu::query()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $like = '%'.$keyword.'%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('name', 'like', $like)
                        ->orWhere('code', 'like', $like)
                        ->orWhere('description', 'like', $like);
                });
            })
            ->orderBy('type')
            ->orderBy('name')
            ->paginate(10);

        return response()->json([
            'menus' => collect($menus->items())->map(fn (Menu $menu) => $this->toArray($menu)),
            'current_page' => $menus->currentPage(),
            'last_page' => $menus->lastPage(),
            'total' => $menus->total(),
        ]);
    }

    /**
     * Store a new menu (AJAX, JSON). Code is generated automatically.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $this->validateMenu($request);

        $menu = DB::transaction(function () use ($data) {
            $menu = Menu::create($data + [
                'code' => 'TMP-'.Str::upper(Str::random(10)),
            ]);

            $menu->update([
                'code' => 'MNU-'.str_pad((string) $menu->id, 4, '0', STR_PAD_LEFT),
            ]);

            return $menu;
        });

        return response()->json([
            'message' => 'Menu tersimpan.',
            'menu' => $this->toArray($menu),
        ], 201);
    }

    /**
     * Update a menu (AJAX, JSON). Code tidak berubah.
     */
    public function update(Request $request, Menu $menu): JsonResponse
    {
        $data = $this->validateMenu($request);

        $menu->update($data);

        return response()->json([
            'message' => 'Menu diperbarui.',
            'menu' => $this->toArray($menu),
        ]);
    }

    /**
     * Delete a menu (AJAX, JSON).
     */
    public function destroy(Menu $menu): JsonResponse
    {
        $menu->delete();

        return response()->json(['message' => 'Menu dihapus.']);
    }

    /**
     * Validate a menu payload.
     *
     * @return array<string, mixed>
     */
    private function validateMenu(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:makanan,minuman'],
            'price' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:20'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama menu wajib diisi.',
            'type.required' => 'Pilih jenis menu.',
            'type.in' => 'Jenis menu harus makanan atau minuman.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
            'unit.required' => 'Satuan wajib diisi.',
            'stock.integer' => 'Stok harus berupa angka bulat.',
            'stock.min' => 'Stok tidak boleh negatif.',
        ]);
    }

    /**
     * Shape a menu for JSON output.
     *
     * @return array<string, mixed>
     */
    private function toArray(Menu $menu): array
    {
        return [
            'id' => $menu->id,
            'code' => $menu->code,
            'name' => $menu->name,
            'type' => $menu->type,
            'price' => (float) $menu->price,
            'unit' => $menu->unit,
            'stock' => $menu->stock,
            'is_active' => (bool) $menu->is_active,
            'description' => $menu->description,
        ];
    }
}
