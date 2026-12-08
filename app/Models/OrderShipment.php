<?php

namespace App\Models;

use App\Enums\ShippingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderShipment extends Model
{
    protected $fillable = [
        'order_id',
        'courier_code',
        'courier_service',
        'shipping_cost',
        'tracking_number',
        'status',
        'shipped_at',
        'delivered_at',
        'mock_tracking_history',
    ];

    protected function casts(): array
    {
        return [
            'status' => ShippingStatus::class,
            'shipping_cost' => 'integer',
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
            'mock_tracking_history' => 'array',
        ];
    }

    public function courierLabel(): string
    {
        return strtoupper($this->courier_code).' '.$this->courier_service;
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
