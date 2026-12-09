<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomOrder extends Model
{
    use HasFactory, SoftDeletes;

    public const WAITING = 'menunggu_penawaran';

    public const OFFERED = 'penawaran_dikirim';

    public const ACCEPTED = 'disetujui';

    public const REJECTED = 'ditolak';

    public const CANCELLED = 'dibatalkan';

    protected $fillable = [
        'customer_id',
        'event_type',
        'product_type',
        'quantity',
        'budget',
        'event_date',
        'theme',
        'description',
        'offer_price',
        'offer_note',
        'status',
        'offered_at',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'budget' => 'decimal:2',
            'event_date' => 'date',
            'offer_price' => 'decimal:2',
            'offered_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(CustomOrderFile::class);
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }

    public function scopeForCustomer(Builder $query, int $customerId): Builder
    {
        return $query->where('customer_id', $customerId);
    }

    public function isWaiting(): bool
    {
        return $this->status === self::WAITING;
    }

    public function isOffered(): bool
    {
        return $this->status === self::OFFERED;
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, [self::WAITING, self::OFFERED], true);
    }
}
