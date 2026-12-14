<?php

/**
 * @copyright Copyright (c) 2026 Ramli (ramli.baharuddin@gmail.com)
 * @license   All Rights Reserved
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable([
    'user_id',
    'title',
    'scheme',
    'year',
    'start_date',
    'end_date',
    'partner_name',
    'location',
    'funding_source',
    'funding_amount',
    'summary',
    'output_url',
    'sk_file',
    'report_file',
    'verification_status',
    'verified_by',
    'verified_at',
    'verification_note',
])]
class CommunityService extends Model
{
    use HasFactory;

    public const SCHEME_LABELS = [
        'mandiri' => 'Mandiri',
        'internal_lppm' => 'Internal LPPM',
        'hibah_nasional' => 'Hibah Kemdikbudristek / DRTPM',
        'kerjasama_mitra' => 'Kerja Sama Mitra',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'funding_amount' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    public function getSchemeLabelAttribute(): string
    {
        return self::SCHEME_LABELS[$this->scheme] ?? ucfirst(str_replace('_', ' ', (string) $this->scheme));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function members(): HasMany
    {
        return $this->hasMany(CommunityServiceMember::class)->orderBy('member_order');
    }

    public function verificationLogs(): MorphMany
    {
        return $this->morphMany(VerificationLog::class, 'verifiable');
    }

    public function revisionComments(): MorphMany
    {
        return $this->morphMany(RevisionComment::class, 'verifiable')->oldest();
    }

    public function scopeApproved($query)
    {
        return $query->where('verification_status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('verification_status', 'pending');
    }
}
