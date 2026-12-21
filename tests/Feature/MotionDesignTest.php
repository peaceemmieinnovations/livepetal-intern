<?php

test('home exposes premium motion hooks without hiding content', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('data-motion-hero', false)
        ->assertSee('data-hero-title', false)
        ->assertSee('lp-marquee', false)
        ->assertSee('data-story-step', false)
        ->assertSee('data-gallery-item', false)
        ->assertSee('Learn it. Build it. Prove it.');
});

test('founding page exposes gallery motion hooks', function () {
    $this->get(route('founding.index'))
        ->assertOk()
        ->assertSee('data-gallery-card', false)
        ->assertSee('Built by the students who lived it.');
});

test('courses page exposes course card motion hooks', function () {
    $this->get(route('courses.index'))
        ->assertOk()
        ->assertSee('Learn it. Build it. Prove it.')
        ->assertSee('lp-course-hero', false);
});

test('home exposes cinematic v2 motion hooks', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('data-cinematic', false)
        ->assertSee('data-split', false)
        ->assertSee('data-horizontal', false)
        ->assertSee('lp-htrack', false)
        ->assertSee('data-gallery-lightbox', false);
});

test('v3 hero palette hooks present', function () {
    $home = file_get_contents(resource_path('views/marketing/home.blade.php'));
    $css = file_get_contents(resource_path('css/app.css'));
    expect($home)->toContain('lp-hero-v3')->toContain('lp-grad-lime')->toContain('lp-chip')
        ->and($css)->toContain('--lp-lime')->toContain('prefers-reduced-motion');
});

test('split headings group chars by word so mobile never breaks mid-word', function () {
    $js = file_get_contents(resource_path('js/app.js'));
    $css = file_get_contents(resource_path('css/app.css'));
    expect($js)->toContain('lp-split-word')
        ->and($css)->toContain('[data-split] .lp-split-word')
        ->toContain('white-space: nowrap');
});
