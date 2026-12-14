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

#[Fillable([
    'community_service_id',
    'lecturer_id',
    'member_name',
    'member_type',
    'role',
    'member_order',
    'affiliation',
])]
class CommunityServiceMember extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'member_order' => 'integer',
        ];
    }

    public function communityService(): BelongsTo
    {
        return $this->belongsTo(CommunityService::class);
    }

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }
}
