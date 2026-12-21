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
        $order = Order::create($this->validatedData($request));

        return response()->json(['data' => $order->load('customer')], 201);
    }

    public function show(Order $order): JsonResponse
    {
        return response()->json(['data' => $order->load('customer')]);
    }

    public function update(Request $request, Order $order): JsonResponse
    {
        $order->update($this->validatedData($request, partial: true));

        return response()->json(['data' => $order->refresh()->load('customer')]);
    }

    private function validatedData(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'customer_id' => [$required, 'integer', 'exists:customers,id'],
            'weight' => [$required, 'numeric', 'gt:0', 'max:1000'],
            'service_type' => [$required, Rule::in(['regular', 'express'])],
            'notes' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'category' => ['sometimes', Rule::in(['ordinary', 'stain', 'color_bleed'])],
            'care_instructions' => ['sometimes', 'nullable', 'string', 'max:500'],
            'is_paid' => ['sometimes', 'boolean'],
            'status' => ['sometimes', Rule::in(self::STATUSES)],
        ]);
    }
}
