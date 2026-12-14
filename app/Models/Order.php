<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'booking_number',
        'products',
        'total_price',
        'discount_amount',
        'coupon_code',
        'status',
        'first_name',
        'last_name',
        'email',
        'phone',
        'street_address',
        'apartment',
        'city',
        'state',
        'country',
        'postal_code',
        'payment_method',
        'payment_status',
        'shipping_method',
        'shipping_amount',
        'order_notes',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'paid_at',
    ];

    protected $casts = [
        'products' => 'array',
        'total_price' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function paymentLabel(): string
    {
        return match ($this->payment_method) {
            'cash_on_delivery' => 'Cash on delivery',
            'card' => 'Card (Razorpay)',
            'upi' => 'UPI (Razorpay)',
            'netbanking' => 'Netbanking (Razorpay)',
            'wallet' => 'Wallet (Razorpay)',
            default => ucfirst(str_replace('_', ' ', (string) $this->payment_method)),
        };
    }

    public function paymentStatusLabel(): string
    {
        return match ($this->payment_status) {
            'paid' => 'Paid',
            'cod_pending' => 'Pay on delivery',
            'pending' => 'Payment pending',
            'failed' => 'Failed',
            'cancelled' => 'Cancelled',
            default => ucfirst(str_replace('_', ' ', (string) $this->payment_status)),
        };
    }

    public function isBooked(): bool
    {
        return in_array($this->status, ['booked', 'confirmed', 'processing', 'shipped', 'delivered'], true);
    }
}
