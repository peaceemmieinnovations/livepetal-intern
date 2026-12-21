<?php

namespace App\Actions;

use App\Models\CourseCertificate;
use App\Models\CourseEnrollment;
use App\Models\QuizAttempt;
use App\Services\EmailAutomation;
use Illuminate\Database\QueryException;
use RuntimeException;

/**
 * Issues the certificate earned by finishing a free course.
 *
 * A certificate is proof, so it is only issued for completion the system
 * has observed: every published lesson finished AND, where the course has
 * a published quiz with questions, a passed attempt at that quiz. Courses
 * without a quiz keep the lessons-only path. Issuing is idempotent and
 * race-safe: the unique (course_id, user_id) index is the backstop, and a
 * concurrent issuer returns the certificate the other request created
 * instead of failing with a duplicate-key error.
 */
class IssueCourseCertificate
{
    public function execute(CourseEnrollment $enrollment): ?CourseCertificate
    {
        $enrollment->refresh();

        if (! $enrollment->isComplete()) {
            return null;
        }

        if ($existing = $enrollment->certificate()) {
            return $existing;
        }

        if (! $this->quizRequirementMet($enrollment)) {
            return null;
        }

        $user = $enrollment->user;

        if ($user === null) {
            throw new RuntimeException('Cannot issue a certificate without a recipient.');
        }

        for ($attempt = 0; $attempt < 3; $attempt++) {
            try {
                $certificate = CourseCertificate::query()->firstOrCreate(
                    [
                        'course_id' => $enrollment->course_id,
                        'user_id' => $user->id,
                    ],
                    [
                        'recipient_name' => $user->name,
                        'issued_at' => now(),
                    ],
                );

                if ($certificate->wasRecentlyCreated) {
                    app(EmailAutomation::class)->certificate($certificate);
                }

                return $certificate;
            } catch (QueryException $exception) {
                // A concurrent request won the race on the unique
                // (course_id, user_id) index, or a generated serial
                // collided. Return the winner, or retry a fresh serial.
                if ($existing = $enrollment->certificate()) {
                    return $existing;
                }

                if ($attempt === 2) {
                    throw $exception;
                }
            }
        }

        return $enrollment->certificate();
    }

    /**
     * Every published quiz that actually has questions must have a passed
     * attempt from this learner. An empty published quiz never blocks a
     * certificate, because there is nothing to pass.
     */
    private function quizRequirementMet(CourseEnrollment $enrollment): bool
    {
        $quizIds = $enrollment->course->quizzes()
            ->published()
            ->whereHas('questions')
            ->pluck('id');

        if ($quizIds->isEmpty()) {
            return true;
        }

        $passedQuizIds = QuizAttempt::query()
            ->whereIn('quiz_id', $quizIds)
            ->where('user_id', $enrollment->user_id)
            ->where('passed', true)
            ->pluck('quiz_id')
            ->unique();

        return $quizIds->diff($passedQuizIds)->isEmpty();
    }
}
