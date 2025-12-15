<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Forecast extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'stock_out_date',
        'recommended_quantity',
        'potential_savings',
        'daily_average_usage',
        'days_until_stockout',
        'urgency',
    ];

    protected $casts = [
        'stock_out_date' => 'date',
        'recommended_quantity' => 'integer',
        'potential_savings' => 'decimal:2',
        'daily_average_usage' => 'decimal:2',
        'days_until_stockout' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeUrgent($query)
    {
        return $query->whereIn('urgency', ['high', 'critical']);
    }

    public function scopeByUrgency($query, string $urgency)
    {
        return $query->where('urgency', $urgency);
    }

    public function isCritical(): bool
    {
        return $this->urgency === 'critical';
    }

    public function isUrgent(): bool
    {
        return in_array($this->urgency, ['high', 'critical']);
    }
}
