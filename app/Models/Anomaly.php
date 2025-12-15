<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Anomaly extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'usage_record_id',
        'detected_date',
        'expected_usage',
        'actual_usage',
        'deviation_percentage',
        'type',
        'acknowledged',
    ];

    protected $casts = [
        'detected_date' => 'date',
        'expected_usage' => 'integer',
        'actual_usage' => 'integer',
        'deviation_percentage' => 'decimal:2',
        'acknowledged' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function usageRecord(): BelongsTo
    {
        return $this->belongsTo(UsageRecord::class);
    }

    public function scopeUnacknowledged($query)
    {
        return $query->where('acknowledged', false);
    }

    public function scopeSpikes($query)
    {
        return $query->where('type', 'spike');
    }

    public function scopeDrops($query)
    {
        return $query->where('type', 'drop');
    }

    public function isSpike(): bool
    {
        return $this->type === 'spike';
    }

    public function acknowledge(): bool
    {
        return $this->update(['acknowledged' => true]);
    }
}
