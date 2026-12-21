<?php

use App\Models\Course;
use Database\Seeders\CourseSeeder;
use Database\Seeders\SkillSeeder;

test('academy seeds seven full beginner to pro courses', function () {
    $this->seed(SkillSeeder::class);
    $this->seed(CourseSeeder::class);

    $courses = Course::query()->published()->with(['modules', 'quizzes.questions'])->get();

    expect($courses)->toHaveCount(7)
        ->and($courses->sum(fn (Course $course) => $course->modules->count()))->toBe(48);

    foreach ($courses as $course) {
        expect($course->modules->count())->toBeGreaterThanOrEqual(6);

        foreach ($course->modules as $module) {
            expect(strlen((string) $module->content))->toBeGreaterThan(2500)
                ->and($module->content)->toContain('OBJECTIVE')
                ->and($module->content)->toContain('WORKED EXAMPLE')
                ->and($module->content)->toContain('EXERCISE')
                ->and($module->content)->toContain('PROJECT CHECKPOINT')
                ->and($module->content)->toContain('RESOURCES')
                ->and($module->content)->toContain('CHECK YOURSELF');
        }

        $quiz = $course->quizzes->first();
        expect($quiz)->not->toBeNull()
            ->and($quiz->questions)->toHaveCount(10);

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
        ->and(Course::query()->published()->count())->toBe(7);
});
