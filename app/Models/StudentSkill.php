<?php

namespace App\Models;

use App\Enums\SkillLevel;
use App\Models\Concerns\ResetsVerificationOnEdit;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'student_profile_id', 'skill_id', 'level', 'first_practiced_on', 'last_practiced_on',
    'evidence', 'is_verified', 'verified_by', 'verified_at', 'project_id',
])]
class StudentSkill extends Model
{
    use HasFactory, ResetsVerificationOnEdit;

    protected function casts(): array
    {
        return [
            'level' => SkillLevel::class,
            'first_practiced_on' => 'date',
            'last_practiced_on' => 'date',
            'is_verified' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    protected function verificationContentFields(): array
    {
        return ['skill_id', 'level', 'evidence', 'project_id'];
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function skill(): BelongsTo
    {
        return $this->belongsTo(Skill::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
