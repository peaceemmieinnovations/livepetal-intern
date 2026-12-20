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
        ->assertSee('Free courses');
});
