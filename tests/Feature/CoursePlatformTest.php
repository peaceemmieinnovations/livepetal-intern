<?php

test('course catalogue has search filters tracks duration sort and resume', function () {
    $view = file_get_contents(resource_path('views/pages/⚡courses-index.blade.php'));
    expect($view)->toContain('All tracks')->toContain('Any duration')->toContain('Most popular')
        ->toContain('Continue learning')->toContain('Certificate path')->toContain('lp-course-cover');
});

test('course detail has curriculum accordion sticky card and certificate path', function () {
    $view = file_get_contents(resource_path('views/pages/⚡courses-show.blade.php'));
    expect($view)->toContain("What you'll learn")->toContain('lp-accordion')->toContain('lp-sticky-card')
        ->toContain('Certificate path')->toContain('Quiz unlocks after lessons')->toContain('founding cohort');
});

test('quiz is gated by lesson completion and shows answered progress', function () {
    $view = file_get_contents(resource_path('views/pages/⚡course-quiz.blade.php'));
    expect($view)->toContain('Quiz locked')->toContain('data-quiz-form')->toContain('data-quiz-bar')
        ->toContain('abort_unless($this->unlocked(), 403)');
});
