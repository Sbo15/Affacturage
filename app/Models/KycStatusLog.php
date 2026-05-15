<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KycStatusLog extends Model
{
    protected $guarded = ['id'];

    public function kycRecord(): BelongsTo
    {
        return $this->belongsTo(KycRecord::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
