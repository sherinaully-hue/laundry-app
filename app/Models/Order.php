<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'weight',
        'price_per_kg',
        'total_price',
        'fulfillment_method',
        'destination_address',
        'service_type',
        'notes',
        'category',
        'care_instructions',
        'is_paid',
        'status',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'price_per_kg' => 'integer',
        'total_price' => 'integer',
        'is_paid' => 'boolean',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
