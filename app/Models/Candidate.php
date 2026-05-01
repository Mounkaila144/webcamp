<?php

namespace App\Models;

use Database\Factories\CandidateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'slug', 'first_name', 'last_name', 'email', 'phone',
    'university', 'study_level', 'photo_path', 'status',
    'rejected_reason', 'votes_count',
    'consent_terms', 'consent_image_rights',
])]
class Candidate extends Model
{
    /** @use HasFactory<CandidateFactory> */
    use HasFactory;

    public const STATUS_PENDING   = 'pending';
    public const STATUS_VALIDATED = 'validated';
    public const STATUS_REJECTED  = 'rejected';

    protected function casts(): array
    {
        return [
            'consent_terms'        => 'boolean',
            'consent_image_rights' => 'boolean',
            'votes_count'          => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getProfileUrlAttribute(): string
    {
        return url('/p/' . $this->slug);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }
}
