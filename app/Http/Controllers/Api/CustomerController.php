<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Customer::query()->withCount('orders')->orderBy('name');
        $search = trim((string) $request->query('search', ''));

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return response()->json(['data' => $query->paginate(20)]);
    }

    public function store(Request $request): JsonResponse
    {
        $customer = Customer::create($this->validatedData($request));

        return response()->json(['data' => $customer], 201);
    }

    public function show(Customer $customer): JsonResponse
    {
        return response()->json(['data' => $customer->loadCount('orders')]);
    }

    public function update(Request $request, Customer $customer): JsonResponse
    {
        $customer->update($this->validatedData($request, $customer));

        return response()->json(['data' => $customer->refresh()]);
    }

    public function destroy(Customer $customer): JsonResponse
    {
        if ($customer->orders()->exists()) {
            return response()->json([
                'message' => 'Pelanggan memiliki riwayat pesanan dan tidak dapat dihapus.',
            ], 409);
        }

        $customer->delete();

        return response()->json(['message' => 'Pelanggan berhasil dihapus.']);
    }

    public function orders(Customer $customer): JsonResponse
    {
        return response()->json([
            'customer' => $customer,
            'data' => $customer->orders()->with('customer')->latest()->paginate(20),
        ]);
    }

    private function validatedData(Request $request, ?Customer $customer = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => [
                'required',
                'string',
                'max:30',
                Rule::unique('customers', 'phone')->ignore($customer?->id),
            ],
            'address' => ['required', 'string', 'max:255'],
        ]);
    }
}
