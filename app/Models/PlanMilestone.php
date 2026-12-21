<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['learning_plan_id', 'month_number', 'title', 'focus', 'deliverable', 'due_on', 'completed_at', 'evidence'])]
class PlanMilestone extends Model
{
    protected function casts(): array
    {
        return ['due_on' => 'date', 'completed_at' => 'datetime', 'month_number' => 'integer'];
    }

    public function learningPlan(): BelongsTo
    {
        return $this->belongsTo(LearningPlan::class);
    }

    public function isComplete(): bool
    {
        return $this->completed_at !== null;
    }
}
