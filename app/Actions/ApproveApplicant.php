<?php

namespace App\Actions;

use App\Enums\UserRole;
use App\Models\Cohort;
use App\Models\Placement;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\EmailAutomation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Approves a membership application and provisions everything an intern
 * needs in one transaction: student role, unique username, student
 * profile, cohort, placement and supervisor. Approval must never leave a
 * student facing a dead end.
 */
class ApproveApplicant
{
    public function execute(User $applicant, User $reviewer, ?int $cohortId = null, ?int $supervisorId = null): User
    {
        abort_unless($applicant->isAwaitingApproval(), 422);

        $approved = DB::transaction(function () use ($applicant, $reviewer, $cohortId, $supervisorId): User {
            $cohort = $this->resolveCohort($cohortId, $reviewer);
            $supervisor = $this->resolveSupervisor($supervisorId);

            $applicant->forceFill([
                'role' => UserRole::Student->value,
                'username' => $applicant->username ?: $this->uniqueUsername($applicant->name),
                'approved_at' => now(),
                'approved_by' => $reviewer->getKey(),
                'rejected_at' => null,
                'rejected_by' => null,
                'decision_note' => null,
            ])->save();

            StudentProfile::query()->updateOrCreate(
                ['user_id' => $applicant->getKey()],
                [
                    'cohort_id' => $cohort->getKey(),
                    'approved_at' => now(),
                    'approved_by' => $reviewer->getKey(),
                ],
            );

            Placement::query()->updateOrCreate(
                ['student_id' => $applicant->getKey()],
                [
                    'cohort_id' => $cohort->getKey(),
                    'supervisor_id' => $supervisor?->getKey(),
                    'starts_on' => $cohort->starts_on,
                    'ends_on' => $cohort->ends_on,
                    'status' => Placement::STATUS_ACTIVE,
                    'approved_at' => now(),
                ],
            );

            return $applicant->refresh();
        });

        app(EmailAutomation::class)->supervisorApproval(
            $approved,
            $approved->placement?->supervisor,
        );

        return $approved;
    }

    private function resolveCohort(?int $cohortId, User $reviewer): Cohort
    {
        if ($cohortId !== null) {
            return Cohort::query()->findOrFail($cohortId);
        }

        $cohort = Cohort::query()
            ->whereIn('status', [Cohort::STATUS_ACTIVE, Cohort::STATUS_PLANNED])
            ->orderByDesc('starts_on')
            ->first();

        if ($cohort !== null) {
            return $cohort;
        }

        $startsOn = today();

        return Cohort::query()->create([
            'name' => 'LivePetal IT Cohort '.$startsOn->format('Y'),
            'slug' => 'livepetal-it-'.$startsOn->format('Y').'-'.$startsOn->format('m'),
            'academic_year' => $startsOn->format('Y'),
            'starts_on' => $startsOn,
            'ends_on' => $startsOn->copy()->addMonths(6)->subDay(),
            'status' => Cohort::STATUS_ACTIVE,
            'notes' => 'Created automatically on first intern approval.',
            'created_by' => $reviewer->getKey(),
        ]);
    }

    private function resolveSupervisor(?int $supervisorId): ?User
    {
        if ($supervisorId !== null) {
            return User::query()
                ->where('role', UserRole::Supervisor->value)
                ->findOrFail($supervisorId);
        }

        return User::query()
            ->where('role', UserRole::Supervisor->value)
            ->where('status', User::STATUS_ACTIVE)
            ->orderBy('id')
            ->first();
    }

    private function uniqueUsername(string $name): string
    {
        $base = Str::slug($name) ?: 'intern';
        $username = $base;
        $suffix = 2;

        while (User::query()->where('username', $username)->exists()) {
            $username = "{$base}-{$suffix}";
            $suffix++;
        }

        return $username;
    }
}
