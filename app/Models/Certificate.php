<?php

namespace App\Models;

use App\Enums\ReviewStatus;
use App\Enums\Visibility;
use App\Models\Concerns\ResetsVerificationOnEdit;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'student_profile_id', 'title', 'issuer', 'issued_on', 'credential_url',
    'document_id', 'visibility', 'review_status', 'verified_by', 'verified_at',
])]
class Certificate extends Model
{
    use HasFactory, ResetsVerificationOnEdit, SoftDeletes;

    protected function casts(): array
    {
        return [
            'issued_on' => 'date',
            'visibility' => Visibility::class,
            'review_status' => ReviewStatus::class,
            'verified_at' => 'datetime',
        ];
    }

    protected function verificationContentFields(): array
    {
        return ['title', 'issuer', 'issued_on', 'credential_url', 'document_id'];
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('review_status', ReviewStatus::Verified->value);
    }

    public function scopePublicFacing(Builder $query): Builder
    {
        return $query
            ->whereIn('visibility', Visibility::publicLevels())
            ->where('review_status', ReviewStatus::Verified->value);
    }
}
