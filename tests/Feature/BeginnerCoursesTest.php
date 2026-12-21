<?php

test('tech from zero starter course is plain language with tasks and storyboard', function () {
    $course = file_get_contents(database_path('seeders/Courses/BeginnerTechCourse.php'));
    expect($course)->toContain('Start here: tech from zero')
        ->toContain('WORDS TO KNOW')->toContain('DO IT NOW — YOUR TASK CHECKLIST')
        ->toContain('WATCH FIRST — VIDEO SCRIPT AND STORYBOARD')
        ->toContain('never share')->toContain('tech-from-zero.svg');
    expect(substr_count($course, "'title' =>"))->toBeGreaterThanOrEqual(8);
});

test('every catalogue lesson gets a beginner scaffold at seed time', function () {
    $seeder = file_get_contents(database_path('seeders/CourseSeeder.php'));
    expect($seeder)->toContain('BeginnerTechCourse::definition()')
        ->toContain('beginnerWrap')->toContain('IN SIMPLE WORDS')
        ->toContain('BEFORE YOU START')->toContain('IF YOU GET STUCK')
        ->toContain('Scene 1 (0:00)');
});

test('lesson player uses plain labels checklists and storyboard cards', function () {
    $view = file_get_contents(resource_path('views/pages/⚡courses-show.blade.php'));
    expect($view)->toContain('By the end, you can')->toContain('data-task-check')
        ->toContain('lp-scene')->toContain('Lesson :n of :total')
        ->toContain('Watch first');
    $index = file_get_contents(resource_path('views/pages/⚡courses-index.blade.php'));
    expect($index)->toContain('New to tech?')->toContain('start-here-tech-from-zero');
});
