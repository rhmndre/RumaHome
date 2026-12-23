<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = [
        'pending',
        'processing',
        'shipped',
        'completed',
        'cancelled',
    ];

    public const PAYMENT_STATUSES = [
        'pending',
        'paid',
        'failed',
        'expired',
        'partially_refunded',
        'refunded',
    ];

    protected $fillable = [
        'user_id',
        'order_number',
        'customer_name',
        'shipping_recipient_name',
        'customer_email',
        'phone',
        'shipping_address',
        'voucher_id',
        'discount_total',
        'notes',
        'status',
        'total',
        'payment_status',
        'payment_url',
        'cancellation_status',
        'cancellation_reason',
        'cancellation_requested_at',
        'cancellation_review_note',
        'cancellation_reviewed_by',
        'cancellation_reviewed_at',
        'refund_reference',
        'refunded_at',
    ];

    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'discount_total' => 'decimal:2',
            'cancellation_requested_at' => 'datetime',
            'cancellation_reviewed_at' => 'datetime',
            'refunded_at' => 'datetime',
        ];
    }

    public function paymentStatusLabel(): string
    {
        return match ($this->payment_status) {
            'pending' => 'Menunggu pembayaran',
            'paid' => 'Sukses',
            'failed' => 'Gagal',
            'expired' => 'Kedaluwarsa',
            'partially_refunded' => 'Pengembalian sebagian',
            'refunded' => 'Dikembalikan',
            default => ucfirst($this->payment_status),
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function sellerOrders(): HasMany
    {
        return $this->hasMany(SellerOrder::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function voucherRedemption(): HasMany
    {
        return $this->hasMany(VoucherRedemption::class);
    }
}
