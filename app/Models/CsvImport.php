<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CsvImport extends Model
{
    use HasFactory;

    protected $fillable = [
        'filename',
        'records_imported',
        'records_failed',
        'status',
        'error_message',
    ];

    protected $casts = [
        'records_imported' => 'integer',
        'records_failed' => 'integer',
    ];

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function markAsProcessing(): bool
    {
        return $this->update(['status' => 'processing']);
    }

    public function markAsCompleted(int $imported, int $failed = 0): bool
    {
        return $this->update([
            'status' => 'completed',
            'records_imported' => $imported,
            'records_failed' => $failed,
        ]);
    }

    public function markAsFailed(string $message): bool
    {
        return $this->update([
            'status' => 'failed',
            'error_message' => $message,
        ]);
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function hasFailed(): bool
    {
        return $this->status === 'failed';
    }
}
