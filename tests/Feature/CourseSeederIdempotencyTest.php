<?php

use App\Models\Course;
use App\Models\CourseModuleCompletion;
use App\Models\QuizAttempt;
use App\Models\Skill;
use App\Models\User;
use Database\Seeders\CourseSeeder;

test('course seeder runs standalone and creates its skills', function () {
    // No SkillSeeder first: a live re-seed must still produce a ready
    // catalogue, including the starter course skill.
    $this->seed(CourseSeeder::class);

    expect(Course::query()->published()->count())->toBe(8)
        ->and(Skill::query()->where('slug', 'tech-foundations')->exists())->toBeTrue()
        ->and(Course::query()->whereNull('category_id')->count())->toBe(0);

    foreach (Course::query()->published()->with('modules')->get() as $course) {
        expect($course->modules->contains(fn ($module) => $module->hasVideo()))->toBeTrue();
    }
});

test('reseeding preserves ids progress attempts and admin video', function () {
    $this->seed(CourseSeeder::class);

    $course = Course::query()->where('slug', 'version-control-with-git-for-beginners')->firstOrFail();
    $moduleIds = $course->modules()->pluck('id')->all();
    $quiz = $course->quizzes()->firstOrFail();
    $questionIds = $quiz->questions()->pluck('id')->all();
    $publishedAt = $course->published_at;

    // An admin-chosen video and real learner progress.
    $first = $course->modules()->orderBy('sort_order')->firstOrFail();
    $first->update(['external_url' => 'https://youtu.be/adminChosen1', 'content_type' => 'video']);

    $user = User::factory()->create();
    $enrollment = $course->enrollments()->create([
        'user_id' => $user->id,
        'enrolled_at' => now(),
        'started_at' => now(),
        'progress_percent' => 14,
    ]);
    $completion = CourseModuleCompletion::query()->create([
        'course_module_id' => $first->id,
        'course_enrollment_id' => $enrollment->id,
        'user_id' => $user->id,
        'completed_at' => now(),
    ]);
    $attempt = QuizAttempt::query()->create([
        'quiz_id' => $quiz->id,
        'user_id' => $user->id,
        'answers' => [0, 1],
        'score' => 2,
        'total' => 10,
        'passed' => false,
    ]);

    $this->seed(CourseSeeder::class);
    $this->seed(CourseSeeder::class);

    $course->refresh();
    expect(Course::query()->published()->count())->toBe(8)
        ->and($course->modules()->pluck('id')->all())->toBe($moduleIds)
        ->and($course->quizzes()->firstOrFail()->id)->toBe($quiz->id)
        ->and($course->quizzes()->firstOrFail()->questions()->pluck('id')->all())->toBe($questionIds)
        ->and($course->published_at->equalTo($publishedAt))->toBeTrue()
        ->and($first->refresh()->external_url)->toBe('https://youtu.be/adminChosen1')
        ->and(CourseModuleCompletion::query()->whereKey($completion->id)->exists())->toBeTrue()
        ->and(QuizAttempt::query()->whereKey($attempt->id)->exists())->toBeTrue();
});

test('reseeding leaves admin made courses untouched', function () {
    $this->seed(CourseSeeder::class);

    $adminCourse = Course::query()->create([
        'title' => 'Admin workshop',
        'slug' => 'admin-workshop',
        'summary' => 'Made by hand in admin.',
        'description' => 'Must survive catalogue reseeding.',
        'level' => 'beginner',
        'estimated_minutes' => 30,
        'status' => 'published',
        'published_at' => now(),
    ]);
    $lesson = $adminCourse->modules()->create([
        'title' => 'Handmade lesson',
        'content' => 'Handmade content.',
        'content_type' => 'text',
        'duration_minutes' => 30,
        'sort_order' => 1,
        'is_published' => true,
    ]);

    $this->seed(CourseSeeder::class);

    expect($adminCourse->refresh()->status->value)->toBe('published')
        ->and($adminCourse->modules()->whereKey($lesson->id)->exists())->toBeTrue()
        ->and(Course::query()->published()->count())->toBe(9);
});
