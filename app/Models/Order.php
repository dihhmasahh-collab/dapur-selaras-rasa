<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    public const CANCELLED = 'dibatalkan';

    public const PENDING_PAYMENT = 'menunggu_pembayaran';

    public const COMPLETED = 'selesai';

    protected $fillable = [
        'order_number',
        'customer_id',
        'voucher_id',
        'custom_order_id',
        'delivery_area_id',
        'event_date',
        'delivery_method',
        'recipient_name',
        'recipient_phone',
        'delivery_address',
        'payment_scheme',
        'dp_percentage',
        'subtotal',
        'discount_amount',
        'shipping_cost',
        'total_amount',
        'amount_paid',
        'status',
        'notes',
        'cancelled_at',
        'cancelled_by_user_id',
        'cancellation_reason',
        'payment_method',
        'payment_due_at',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'dp_percentage' => 'decimal:2',
            'payment_due_at' => 'datetime',
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'cancelled_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function customOrder(): BelongsTo
    {
        return $this->belongsTo(CustomOrder::class);
    }

    public function deliveryArea(): BelongsTo
    {
        return $this->belongsTo(DeliveryArea::class);
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by_user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function voucherUsage(): HasOne
    {
        return $this->hasOne(VoucherUsage::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function pendingPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->where('status', 'pending')->latestOfMany();
    }

    public function scopeForCustomer(Builder $query, int $customerId): Builder
    {
        return $query->where('customer_id', $customerId);
    }

    public function scopeNotCancelled(Builder $query): Builder
    {
        return $query->where('status', '!=', self::CANCELLED);
    }

    public function scopePendingPayment(Builder $query): Builder
    {
        return $query->where('status', self::PENDING_PAYMENT);
    }

    public function scopeBetweenDates(Builder $query, string $from, string $to): Builder
    {
        return $query->whereBetween('event_date', [$from, $to]);
    }

    public function isCancelled(): bool
    {
        return $this->status === self::CANCELLED;
    }

    public function isCod(): bool
    {
        return $this->payment_method === 'cod';
    }

    public function isFullyPaid(): bool
    {
        return (float) $this->amount_paid + 0.01 >= (float) $this->total_amount;
    }

    public function remainingAmount(): float
    {
        return round(max(0, (float) $this->total_amount - (float) $this->amount_paid), 2);
    }

    public function canBeReviewed(): bool
    {
        return $this->status === self::COMPLETED && $this->review === null;
    }
}
