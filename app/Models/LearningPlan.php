<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LearningPlan extends Model
{
    protected $fillable = ['student_profile_id', 'placement_id', 'title', 'track', 'starts_on', 'ends_on', 'status'];

    protected function casts(): array
    {
        return ['starts_on' => 'date', 'ends_on' => 'date'];
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(PlanMilestone::class)->orderBy('month_number');
    }

    public function progressPercentage(): int
    {
        $total = $this->milestones()->count();

        return $total === 0 ? 0 : (int) round($this->milestones()->whereNotNull('completed_at')->count() / $total * 100);
    }
}
