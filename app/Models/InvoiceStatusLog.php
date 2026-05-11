<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceStatusLog extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'data' => 'array',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFromLabelAttribute(): ?string
    {
        return $this->from_status ? (Invoice::STATUSES[$this->from_status] ?? $this->from_status) : null;
    }

    public function getToLabelAttribute(): string
    {
        return Invoice::STATUSES[$this->to_status] ?? $this->to_status;
    }
}
