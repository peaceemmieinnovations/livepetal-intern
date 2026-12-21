<?php

test('academy experience has path sticky filters and lesson focus', function () {
    $index = file_get_contents(resource_path('views/pages/⚡courses-index.blade.php'));
    $show = file_get_contents(resource_path('views/pages/⚡courses-show.blade.php'));
    $css = file_get_contents(resource_path('css/app.css'));
    expect($index)->toContain('Beginner to pro')->toContain('lp-path-rail')->toContain('lp-filter-bar')
        ->and($show)->toContain('lp-lesson-focus')->toContain('lp-mobile-course-cta')->toContain('id="curriculum"')
        ->and($css)->toContain('LivePetal Academy v5')->toContain('.lp-cert-shine');
});
