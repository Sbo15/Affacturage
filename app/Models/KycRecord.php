<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class KycRecord extends Model
{
    protected $guarded = ['id'];

    public const STATUSES = [
        'not_started' => 'Non démarré',
        'draft' => 'Brouillon',
        'submitted' => 'Soumis',
        'in_review' => 'En revue',
        'approved' => 'Approuvé',
        'rejected' => 'Rejeté',
        'changes_requested' => 'Modifications demandées',
    ];

    protected $casts = [
        'payload' => 'array',
        'documents' => 'array',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function kycable(): MorphTo
    {
        return $this->morphTo();
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(KycStatusLog::class)->orderBy('created_at');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
