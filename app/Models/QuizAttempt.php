<?php

namespace App\Models;

use App\Actions\IssueCourseCertificate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizAttempt extends Model
{
    protected $fillable = ['quiz_id', 'user_id', 'answers', 'score', 'total', 'passed'];

    protected function casts(): array
    {
        return ['answers' => 'array', 'passed' => 'boolean', 'score' => 'integer', 'total' => 'integer'];
    }

    protected static function booted(): void
    {
        // Passing the final quiz is the last step of the certificate path
        // (lessons -> quiz -> certificate), so a passed attempt issues the
        // certificate immediately when the lessons are already complete.
        // IssueCourseCertificate re-checks both conditions and is
        // idempotent, so a retake or an early pass can never mint a
        // certificate the learner has not earned.
        static::created(function (self $attempt): void {
            if (! $attempt->passed) {
                return;
            }

            $courseId = $attempt->quiz?->course_id;

            if ($courseId === null) {
                return;
            }

            $enrollment = CourseEnrollment::query()
                ->where('course_id', $courseId)
                ->where('user_id', $attempt->user_id)
                ->first();

            if ($enrollment !== null) {
                app(IssueCourseCertificate::class)->execute($enrollment);
            }
        });
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
