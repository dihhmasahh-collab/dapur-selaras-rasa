<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyCapacity extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'category_id',
        'capacity_max',
        'reserved_units',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'capacity_max' => 'integer',
            'reserved_units' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function isUnlimited(): bool
    {
        return $this->capacity_max === null;
    }

    public function remainingUnits(): ?int
    {
        if ($this->capacity_max === null) {
            return null;
        }

        return max(0, $this->capacity_max - $this->reserved_units);
    }

    public function scopeForDate(Builder $query, string $date): Builder
    {
        return $query->whereDate('date', $date);
    }
}
