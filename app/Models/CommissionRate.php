<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionRate extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'rate' => 'decimal:4',
        'bank_share' => 'decimal:2',
        'insurance_share' => 'decimal:2',
        'admin_share' => 'decimal:2',
        'tax_share' => 'decimal:2',
        'is_active' => 'boolean',
        'effective_from' => 'date',
        'effective_to' => 'date',
    ];

    public static function findForDays(int $days): ?self
    {
        return self::query()
            ->where('is_active', true)
            ->where('days_from', '<=', $days)
            ->where(function ($q) use ($days) {
                $q->whereNull('days_to')->orWhere('days_to', '>=', $days);
            })
            ->orderByDesc('days_from')
            ->first();
    }
}
