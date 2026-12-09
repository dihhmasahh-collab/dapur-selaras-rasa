<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromotionTarget extends Model
{
    use HasFactory;

    protected $fillable = [
        'promotion_id',
        'target_type',
        'target_id',
    ];

    protected function casts(): array
    {
        return [
            'target_id' => 'integer',
        ];
    }

    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }

    public function product(): BelongsTo
{
    return $this->belongsTo(Product::class, 'target_id')
        ->where('target_type', 'product');
}

public function category(): BelongsTo
{
    return $this->belongsTo(Category::class, 'target_id')
        ->where('target_type', 'category');
}

    public function scopeForProduct(Builder $query): Builder
    {
        return $query->where('target_type', 'product');
    }

    public function scopeForCategory(Builder $query): Builder
    {
        return $query->where('target_type', 'category');
    }
}
