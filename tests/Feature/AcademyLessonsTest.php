<?php

use App\Models\Course;
use Database\Seeders\CourseSeeder;
use Database\Seeders\SkillSeeder;

test('academy seeds eight full beginner to pro courses', function () {
    $this->seed(SkillSeeder::class);
    $this->seed(CourseSeeder::class);

    $courses = Course::query()->published()->with(['modules', 'quizzes.questions'])->get();

    // Start here: tech from zero (8 lessons) plus the seven-course,
    // 48-lesson beginner-to-pro catalogue.
    expect($courses)->toHaveCount(8)
        ->and($courses->sum(fn (Course $course) => $course->modules->count()))->toBe(56);

    foreach ($courses as $course) {
        $isStarter = $course->slug === 'start-here-tech-from-zero';

        expect($course->modules->count())->toBeGreaterThanOrEqual(6)
            ->and($course->category_id)->not->toBeNull();

        foreach ($course->modules as $module) {
            expect($module->is_published)->toBeTrue()
                ->and($module->content)->toContain('CHECK YOURSELF');

            if ($isStarter) {
                expect($module->content)->toContain('IN SIMPLE WORDS')
                    ->toContain('DO IT NOW — YOUR TASK CHECKLIST');
            } else {
                expect(strlen((string) $module->content))->toBeGreaterThan(2500)
                    ->and($module->content)->toContain('OBJECTIVE')
                    ->and($module->content)->toContain('WORKED EXAMPLE')
                    ->and($module->content)->toContain('EXERCISE')
                    ->and($module->content)->toContain('PROJECT CHECKPOINT')
                    ->and($module->content)->toContain('RESOURCES');
            }
        }

        // Every course opens with a watch-first video lesson.
        $first = $course->modules->sortBy('sort_order')->first();
        expect($first->hasVideo())->toBeTrue()
            ->and($first->content)->toContain('WATCH FIRST — VIDEO');

        $quiz = $course->quizzes->first();
        expect($course->quizzes)->toHaveCount(1)
            ->and($quiz)->not->toBeNull()
            ->and($quiz->is_published)->toBeTrue()
            ->and($quiz->questions)->toHaveCount($isStarter ? 8 : 10);

        foreach ($quiz->questions as $question) {
            expect($question->options)->toHaveCount(4)
                ->and($question->correct_option)->toBeBetween(0, 3)
                ->and(strlen((string) $question->explanation))->toBeGreaterThan(40);
        }
    }
});

test('reseeding clears old lessons instead of keeping them', function () {
    $this->seed(SkillSeeder::class);
    $this->seed(CourseSeeder::class);

    $course = Course::query()->published()->firstOrFail();
    $course->modules()->create([
        'title' => 'Old thin lesson',
        'content' => 'Too short.',
        'content_type' => 'text',
        'duration_minutes' => 5,
        'sort_order' => 99,
        'is_published' => true,
    ]);

    $this->seed(CourseSeeder::class);

    expect($course->refresh()->modules()->where('title', 'Old thin lesson')->exists())->toBeFalse()
        ->and(Course::query()->published()->count())->toBe(8);
});
