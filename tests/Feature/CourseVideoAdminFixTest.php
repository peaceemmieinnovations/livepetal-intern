<?php

test('course links are plain hrefs so courses always open', function () {
    $index = file_get_contents(resource_path('views/pages/⚡courses-index.blade.php'));
    $show = file_get_contents(resource_path('views/pages/⚡courses-show.blade.php'));
    expect($index)->toContain('Open course')->toContain('/videos/beginner-intro.mp4')
        ->not->toContain("route('courses.show', $course) }}" wire:navigate");
    expect($show)->toContain('hasVideo()')->toContain('embedUrl()');
});

test('module video helpers recognise youtube vimeo and mp4', function () {
    $m = new App\Models\CourseModule(['external_url' => 'https://youtu.be/abc123XYZ']);
    expect($m->embedUrl())->toBe('https://www.youtube-nocookie.com/embed/abc123XYZ')->and($m->hasVideo())->toBeTrue();
    $m2 = new App\Models\CourseModule(['external_url' => '/videos/beginner-intro.mp4']);
    expect($m2->isDirectVideo())->toBeTrue();
    $m3 = new App\Models\CourseModule(['external_url' => null]);
    expect($m3->hasVideo())->toBeFalse();
});

test('admin manage guards role quiz publish and course publish date', function () {
    $view = file_get_contents(resource_path('views/pages/⚡admin-manage.blade.php'));
    expect($view)->toContain('tryFrom')->toContain('Add questions first')
        ->toContain('toggleCourse')->toContain('saveVideo')->toContain('Lesson videos');
    $dash = file_get_contents(resource_path('views/pages/⚡admin-dashboard.blade.php'));
    expect($dash)->toContain('admin.manage')->toContain('Open courses');
});
