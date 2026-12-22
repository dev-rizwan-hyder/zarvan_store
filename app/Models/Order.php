<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    #[Fillable(['order_number', 'user_id', 'customer_name', 'customer_email', 'customer_phone', 'shipping_address', 'subtotal', 'discount', 'shipping_fee', 'total', 'payment_method', 'payment_status', 'order_status'])]
    protected $fillable = ['order_number', 'user_id', 'customer_name', 'customer_email', 'customer_phone', 'shipping_address', 'subtotal', 'discount', 'shipping_fee', 'total', 'payment_method', 'payment_status', 'order_status'];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'payment_status' => 'string',
            'order_status' => 'string',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeStatus($query, string $status)
    {
        return $query->where('order_status', $status);
    }
}
