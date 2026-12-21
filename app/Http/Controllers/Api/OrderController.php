<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    private const STATUSES = ['received', 'washing', 'ironing', 'ready', 'picked_up', 'cancelled'];

    public function index(Request $request): JsonResponse
    {
        $query = Order::with('customer');

        if ($request->boolean('queue')) {
            $query->whereNotIn('status', ['picked_up', 'cancelled'])
                ->orderByDesc('is_paid')
                ->orderBy('created_at')
                ->orderBy('id');
        } else {
            if ($request->filled('status')) {
                $request->validate(['status' => ['string', Rule::in(self::STATUSES)]]);
                $query->where('status', $request->query('status'));
            }

            $query->latest();
        }

        return response()->json(['data' => $query->paginate(30)]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validatedData($request);
        $data['fulfillment_method'] = $data['fulfillment_method'] ?? 'pickup';
        if ($data['fulfillment_method'] === 'pickup') {
            $data['destination_address'] = null;
        }

        $order = Order::create(array_merge(
            $data,
            $this->pricingForWeight($data['weight'], (int) config('laundry.price_per_kg'))
        ));

        return response()->json(['data' => $order->load('customer')], 201);
    }

    public function show(Order $order): JsonResponse
    {
        return response()->json(['data' => $order->load('customer')]);
    }

    public function update(Request $request, Order $order): JsonResponse
    {
        $data = $this->validatedData($request, partial: true, order: $order);
        if (array_key_exists('weight', $data)) {
            $data = array_merge($data, $this->pricingForWeight($data['weight'], $order->price_per_kg));
        }
        if (array_key_exists('fulfillment_method', $data) || array_key_exists('destination_address', $data)) {
            $data['fulfillment_method'] = $data['fulfillment_method'] ?? $order->fulfillment_method;
            if ($data['fulfillment_method'] === 'pickup') {
                $data['destination_address'] = null;
            }
        }

        $order->update($data);

        return response()->json(['data' => $order->refresh()->load('customer')]);
    }

    private function validatedData(Request $request, bool $partial = false, ?Order $order = null): array
    {
        $required = $partial ? 'sometimes' : 'required';
        $deliveryAddressRequired = $request->input(
            'fulfillment_method',
            $order?->fulfillment_method ?? 'pickup'
        ) === 'delivery' && (
            ! $partial || $request->has('fulfillment_method') || $request->has('destination_address')
        );

        return $request->validate([
            'customer_id' => [$required, 'integer', 'exists:customers,id'],
            'weight' => [$required, 'numeric', 'decimal:0,2', 'gt:0', 'max:1000'],
            'service_type' => [$required, Rule::in(['regular', 'express'])],
            'fulfillment_method' => ['sometimes', Rule::in(['pickup', 'delivery'])],
            'destination_address' => [
                Rule::requiredIf($deliveryAddressRequired),
                'nullable',
                'string',
                'max:500',
            ],
            'notes' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'category' => ['sometimes', Rule::in(['ordinary', 'stain', 'color_bleed'])],
            'care_instructions' => ['sometimes', 'nullable', 'string', 'max:500'],
            'is_paid' => ['sometimes', 'boolean'],
            'status' => ['sometimes', Rule::in(self::STATUSES)],
        ]);
    }

    private function pricingForWeight(string|int|float $weight, int $pricePerKg): array
    {
        $weightInHundredths = (int) round((float) $weight * 100);

        return [
            'price_per_kg' => $pricePerKg,
            'total_price' => intdiv($weightInHundredths * $pricePerKg + 50, 100),
        ];
    }
}
