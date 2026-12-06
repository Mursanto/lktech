<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LkcleanOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'customer_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'customer_address',
        'package_name',
        'unit_price',
        'original_unit_price',
        'quantity',
        'express_addon',
        'express_price',
        'leather_addon',
        'leather_price',
        'delivery_option',
        'delivery_fee',
        'subtotal',
        'discount',
        'total_amount',
        'notes',
        'items',
        'payment_method',
        'payment_status',
        'paid_at',
    ];

    protected $casts = [
        'express_addon' => 'boolean',
        'leather_addon' => 'boolean',
        'items' => 'array',
        'paid_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Return normalized line items whether stored in JSON `items` or legacy single-package columns.
     */
    public function lineItems(): array
    {
        if (is_array($this->items) && count($this->items) > 0) {
            return $this->items;
        }

        $baseAmount = (int) $this->unit_price * (int) $this->quantity;
        return [[
            'package_name'        => $this->package_name,
            'unit_price'          => (int) $this->unit_price,
            'original_unit_price' => (int) $this->original_unit_price,
            'quantity'            => (int) $this->quantity,
            'express_addon'       => (bool) $this->express_addon,
            'express_price'       => (int) $this->express_price,
            'leather_addon'       => (bool) $this->leather_addon,
            'leather_price'       => (int) $this->leather_price,
            'line_total'          => $baseAmount + (int) $this->express_price + (int) $this->leather_price,
        ]];
    }
}
