<?php

namespace App\Models;

use App\Enums\ModuleContentType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One step of a free course. A module is complete once the learner has opened
 * or marked it done; progress is tracked per enrolment so it survives a new
 * enrolment.
 *
 * @property int $id
 * @property int $course_id
 * @property ModuleContentType $content_type
 * @property int $sort_order
 */
class CourseModule extends Model
{
    protected $fillable = [
        'course_id', 'title', 'content', 'content_type', 'external_url',
        'duration_minutes', 'sort_order', 'is_published',
    ];

    /** @use HasFactory<CourseModuleFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'content_type' => ModuleContentType::class,
            'duration_minutes' => 'integer',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function embedUrl(): ?string
    {
        if (! $this->external_url) return null;
        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([\w-]+)~', $this->external_url, $m)) return 'https://www.youtube-nocookie.com/embed/'.$m[1];
        if (preg_match('~vimeo\.com/(\d+)~', $this->external_url, $m)) return 'https://player.vimeo.com/video/'.$m[1];
        return null;
    }
    public function isDirectVideo(): bool { return (bool) preg_match('/\.(mp4|webm)(\?.*)?$/i', (string) $this->external_url); }
    public function hasVideo(): bool { return $this->embedUrl() !== null || $this->isDirectVideo(); }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function completions(): HasMany
    {
        return $this->hasMany(CourseModuleCompletion::class);
    }

    public function isCompletedBy(?CourseEnrollment $enrollment): bool
    {
        if ($enrollment === null) {
            return false;
        }

        return $this->completions()
            ->where('course_enrollment_id', $enrollment->id)
            ->exists();
    }

    public function nextFor(CourseEnrollment $enrollment): ?CourseModule
    {
        return $enrollment->course
            ->publishedModules()
            ->get()
            ->first(fn (CourseModule $module): bool => ! $module->isCompletedBy($enrollment));
    }
}
