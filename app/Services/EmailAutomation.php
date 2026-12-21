<?php

namespace App\Services;

use App\Mail\BrandedTemplateMail;
use App\Models\CourseCertificate;
use App\Models\CourseEnrollment;
use App\Models\EmailAutomationLog;
use App\Models\EmailPreference;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Transactional email for learning events.
 *
 * Email must never break the action that triggered it: with the sync
 * queue on the shared host, an SMTP failure would otherwise fail
 * enrolment, lesson completion, quiz submission or certificate issue,
 * and the dedupe log written before sending would block every retry.
 * Failures are reported, the dedupe log is removed so a later trigger
 * can retry, and the caller always continues.
 */
class EmailAutomation
{
    public function welcome(User $user): bool
    {
        return $this->send($user, 'welcome', "welcome:{$user->id}", 'welcome',
            'Welcome to LivePetal Intern', [
                'name' => $user->name, 'preheader' => 'Your account is ready — start learning and building proof.',
                'actionUrl' => route('courses.index'), 'actionLabel' => 'Explore free courses',
            ]);
    }

    public function courseEnrolled(CourseEnrollment $enrollment): bool
    {
        $enrollment->loadMissing(['user', 'course']);

        return $this->send($enrollment->user, 'course_enrolled', "enrolled:{$enrollment->id}", 'course-enrolled',
            'You are enrolled: '.$enrollment->course->title, [
                'name' => $enrollment->user->name, 'courseTitle' => $enrollment->course->title,
                'preheader' => 'Your lessons, quiz and certificate path are open.',
                'actionUrl' => route('courses.show', $enrollment->course), 'actionLabel' => 'Start lesson one',
                'stats' => ['Lessons' => $enrollment->course->publishedModules()->count(), 'Minutes' => $enrollment->course->estimated_minutes],
            ], 'course_updates');
    }

    public function courseProgress(CourseEnrollment $enrollment): bool
    {
        $milestone = collect([100, 75, 50, 25])->first(fn (int $m): bool => $enrollment->progress_percent >= $m);
        if ($milestone === null) {
            return false;
        }
        $enrollment->loadMissing(['user', 'course']);

        return $this->send($enrollment->user, 'course_progress', "progress:{$enrollment->id}:{$milestone}", 'course-progress',
            "{$milestone}% complete: {$enrollment->course->title}", [
                'name' => $enrollment->user->name, 'courseTitle' => $enrollment->course->title,
                'progress' => $enrollment->progress_percent,
                'preheader' => 'Real progress, honestly recorded.',
                'actionUrl' => route('courses.show', $enrollment->course), 'actionLabel' => 'Continue learning',
                'stats' => ['Progress' => $enrollment->progress_percent.'%', 'Milestone' => $milestone.'%'],
            ], 'course_updates');
    }

    public function quizResult(QuizAttempt $attempt): bool
    {
        $attempt->loadMissing(['user', 'quiz.course']);

        return $this->send($attempt->user, 'quiz_result', "quiz:{$attempt->id}", 'quiz-result',
            ($attempt->passed ? 'You passed: ' : 'Quiz result: ').$attempt->quiz->title, [
                'name' => $attempt->user->name, 'quizTitle' => $attempt->quiz->title,
                'score' => $attempt->score, 'total' => $attempt->total, 'passed' => $attempt->passed,
                'preheader' => $attempt->passed ? 'Excellent work — keep building.' : 'Review and try again when ready.',
                'actionUrl' => route('courses.show', $attempt->quiz->course), 'actionLabel' => 'View course',
                'stats' => ['Score' => "{$attempt->score}/{$attempt->total}", 'Result' => $attempt->passed ? 'Passed' : 'Retry'],
            ], 'quiz_results');
    }

    public function certificate(CourseCertificate $certificate): bool
    {
        $certificate->loadMissing(['user', 'course']);

        return $this->send($certificate->user, 'certificate', "certificate:{$certificate->id}", 'certificate',
            'Certificate earned: '.$certificate->course->title, [
                'name' => $certificate->recipient_name, 'courseTitle' => $certificate->course->title,
                'serial' => $certificate->serial_number, 'preheader' => 'Your verifiable proof is ready.',
                'actionUrl' => $certificate->verifyUrl(), 'actionLabel' => 'Verify certificate',
                'stats' => ['Serial' => $certificate->serial_number, 'Course' => 'Complete'],
            ], 'certificates');
    }

    public function supervisorApproval(User $user, ?User $supervisor = null): bool
    {
        return $this->send($user, 'supervisor_approval', "approval:{$user->id}:{$user->approved_at?->timestamp}", 'supervisor-approval',
            'Approved: your LivePetal internship is ready', [
                'name' => $user->name, 'supervisorName' => $supervisor?->name,
                'preheader' => 'Cohort, placement and supervisor are set.',
                'actionUrl' => route('student.plan'), 'actionLabel' => 'Open my six-month plan',
            ]);
    }

    /** @param array<string, mixed> $stats */
    public function weeklyDigest(User $user, array $stats): bool
    {
        $week = now()->format('o-\WW');

        return $this->send($user, 'weekly_digest', "digest:{$user->id}:{$week}", 'weekly-digest',
            'Your LivePetal week in proof', [
                'name' => $user->name, 'stats' => $stats,
                'preheader' => 'Lessons, activities and your next best step.',
                'actionUrl' => route('dashboard'), 'actionLabel' => 'Open dashboard',
            ], 'weekly_digest');
    }

    /** @param array<string, mixed> $data */
    private function send(?User $user, string $event, string $dedupeKey, string $template, string $subject, array $data, ?string $preference = null): bool
    {
        if ($user === null || blank($user->email)) {
            return false;
        }

        if ($preference !== null && ! EmailPreference::forUser($user)->{$preference}) {
            return false;
        }

        $log = EmailAutomationLog::query()->firstOrCreate(
            ['dedupe_key' => $dedupeKey],
            ['user_id' => $user->id, 'email' => $user->email, 'event' => $event, 'metadata' => ['template' => $template], 'queued_at' => now()],
        );

        if (! $log->wasRecentlyCreated) {
            return false;
        }

        try {
            Mail::to($user->email)->queue(new BrandedTemplateMail($template, $subject, $data));
        } catch (Throwable $exception) {
            // Never let mail break learning. Drop the dedupe log so the
            // next trigger retries instead of being blocked forever.
            $log->delete();
            report($exception);

            return false;
        }

        return true;
    }
}
