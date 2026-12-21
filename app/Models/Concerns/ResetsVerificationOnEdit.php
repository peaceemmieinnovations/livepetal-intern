<?php

namespace App\Models\Concerns;

use App\Enums\ReviewStatus;

/**
 * Editing verified content sends it back for review. Verification must
 * describe the exact content a supervisor approved, never a later edit.
 */
trait ResetsVerificationOnEdit
{
    protected static function bootResetsVerificationOnEdit(): void
    {
        static::updating(function ($model): void {
            $contentFields = $model->verificationContentFields();
            $changed = collect($contentFields)->contains(fn (string $field): bool => $model->isDirty($field));

            if (! $changed) {
                return;
            }

            if (isset($model->review_status) && $model->getOriginal('review_status') === ReviewStatus::Verified) {
                $model->review_status = ReviewStatus::Pending;
                $model->verified_by = null;
                $model->verified_at = null;
            }

            if (isset($model->is_verified) && $model->getOriginal('is_verified')) {
                $model->is_verified = false;
                $model->verified_by = null;
                $model->verified_at = null;
            }
        });
    }

    /**
     * @return array<int, string>
     */
    abstract protected function verificationContentFields(): array;
}
