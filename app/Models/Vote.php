<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'candidate_id', 'voter_ip', 'voter_fingerprint', 'user_agent_hash',
    'status', 'removal_reason', 'removed_by_admin_id', 'removed_at',
])]
class Vote extends Model
{
    public const STATUS_VALID     = 'valid';
    public const STATUS_DUPLICATE = 'duplicate';
    public const STATUS_REJECTED  = 'rejected';
    public const STATUS_REMOVED   = 'removed';

    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'removed_at' => 'datetime',
        ];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function removedBy(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'removed_by_admin_id');
    }
}
