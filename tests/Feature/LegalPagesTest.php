<?php

test('a guest can open the privacy policy', function () {
    $this->get('/privacy')
        ->assertOk()
        ->assertSee('Privacy Policy')
        ->assertSee('free giving-back platform')
        ->assertSee('openid')
        ->assertSee('does not')
        ->assertSee('Gmail messages')
        ->assertSee('hello@livepetalintern.com.ng');
});

test('a guest can open the terms of use', function () {
    $this->get('/terms')
        ->assertOk()
        ->assertSee('Terms of Use')
        ->assertSee('Free giving-back platform')
        ->assertSee('Google sign-in')
        ->assertSee('hello@livepetalintern.com.ng');
});

test('the public footer links to the legal pages', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee(route('privacy'), false)
        ->assertSee(route('terms'), false);
});
