<?php

use App\Models\User;

it('loads public showcase pages without errors', function () {
    $this->get(route('stories.index'))->assertOk()->assertSee('Student experiences');
    $this->get(route('hire'))->assertOk()->assertSee('Hire proven LivePetal talent');
    $this->get(route('opportunities.index'))->assertOk()->assertSee('Opportunities');
});

it('redirects insights to blog and reports to login for guests', function () {
    $this->get(route('insights.index'))->assertRedirect('/blog');
    $this->get(route('reports.index'))->assertRedirect(route('login'));
});

it('searches founding products and opens product detail', function () {
    $this->get(route('products.index', ['q' => 'Salem']))
        ->assertOk()
        ->assertSee('Salem.Edu')
        ->assertDontSee('Heekoy');

    $this->get(route('products.show', 'salem-edu'))
        ->assertOk()
        ->assertSee('Salem.Edu')
        ->assertSee('Founding cohort product');
});

it('shows dashboard instead of sign in in footer when signed in', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('home'))
        ->assertOk()
        ->assertSee('Dashboard')
        ->assertDontSee('>Sign in<', false);
});

it('uses clear sign in labels', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Sign in to LivePetal Intern')
        ->assertSee('Continue with Google')
        ->assertSee('Email address')
        ->assertSee('Create a free account');
});
