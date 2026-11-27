<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Show the customer master data page.
     */
    public function index(): View
    {
        return view('master.customers', [
            'page_title' => 'Customer',
        ]);
    }

    /**
     * Fetch customers (AJAX, JSON). Paginated + searchable.
     */
    public function data(Request $request): JsonResponse
    {
        $keyword = trim((string) $request->query('q', ''));

        $customers = Customer::query()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $like = '%'.$keyword.'%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('name', 'like', $like)
                        ->orWhere('code', 'like', $like)
                        ->orWhere('phone', 'like', $like);
                });
            })
            ->orderBy('id')
            ->paginate(10);

        return response()->json([
            'customers' => collect($customers->items())->map(fn (Customer $c) => $this->toArray($c)),
            'current_page' => $customers->currentPage(),
            'last_page' => $customers->lastPage(),
            'total' => $customers->total(),
        ]);
    }

    /**
     * Search customers by name, code, or phone (AJAX, paginated JSON).
     */
    public function search(Request $request): JsonResponse
    {
        $keyword = trim((string) $request->query('q', ''));

        $customers = Customer::query()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $like = '%'.$keyword.'%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('name', 'like', $like)
                        ->orWhere('code', 'like', $like)
                        ->orWhere('phone', 'like', $like);
                });
            })
            ->orderBy('name')
            ->paginate(5);

        return response()->json([
            'customers' => collect($customers->items())->map(fn (Customer $c) => [
                'id' => $c->id,
                'code' => $c->code,
                'name' => $c->name,
                'phone' => $c->phone,
            ]),
            'current_page' => $customers->currentPage(),
            'last_page' => $customers->lastPage(),
            'total' => $customers->total(),
        ]);
    }

    /**
     * Store a new customer (AJAX, JSON). Code is generated automatically.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $this->validateCustomer($request);

        $customer = DB::transaction(function () use ($data) {
            $customer = Customer::create($data + [
                'code' => 'TMP-'.Str::upper(Str::random(10)),
            ]);

            $customer->update([
                'code' => 'CUST-'.str_pad((string) $customer->id, 4, '0', STR_PAD_LEFT),
            ]);

            return $customer;
        });

        return response()->json([
            'message' => 'Customer tersimpan.',
            'customer' => $this->toArray($customer),
        ], 201);
    }

    /**
     * Update a customer (AJAX, JSON). Code tidak berubah.
     */
    public function update(Request $request, Customer $customer): JsonResponse
    {
        $data = $this->validateCustomer($request);

        $customer->update($data);

        return response()->json([
            'message' => 'Customer diperbarui.',
            'customer' => $this->toArray($customer),
        ]);
    }

    /**
     * Delete a customer (AJAX, JSON).
     */
    public function destroy(Customer $customer): JsonResponse
    {
        $customer->delete();

        return response()->json(['message' => 'Customer dihapus.']);
    }

    /**
     * Validate a customer payload.
     *
     * @return array<string, mixed>
     */
    private function validateCustomer(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
        ], [
            'name.required' => 'Nama customer wajib diisi.',
        ]);
    }

    /**
     * Shape a customer for JSON output.
     *
     * @return array<string, mixed>
     */
    private function toArray(Customer $customer): array
    {
        return [
            'id' => $customer->id,
            'code' => $customer->code,
            'name' => $customer->name,
            'phone' => $customer->phone,
        ];
    }
}
