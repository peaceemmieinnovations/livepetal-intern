<?php

use App\Enums\UserRole;
use App\Models\CommunityPost;
use App\Models\NewsletterSubscriber;
use App\Models\User;

test('suspended admin cannot open admin area or pass approve gate', function () {
    $admin = User::factory()->admin()->create(['status' => User::STATUS_SUSPENDED]);
    $this->actingAs($admin)->get(route('admin.dashboard'))->assertForbidden();
    expect($admin->can('approve-members'))->toBeFalse();
});

test('unverified registration never grants super admin', function () {
    $this->post(route('register'), [
        'name' => 'Imposter', 'email' => 'peaceemmieinnovations@gmail.com',
        'password' => 'Str0ng!Password123', 'password_confirmation' => 'Str0ng!Password123',
    ]);
    $user = User::query()->where('email', 'peaceemmieinnovations@gmail.com')->first();
    if ($user !== null) {
        expect($user->role)->not->toBe(UserRole::SuperAdmin);
    }
});

test('public form cannot reactivate an unsubscribed address', function () {
    $subscriber = NewsletterSubscriber::query()->create([
        'email' => 'out@example.com', 'status' => 'unsubscribed', 'unsubscribed_at' => now(),
    ]);
    $this->post(route('newsletter.subscribe'), ['email' => 'out@example.com'])->assertRedirect();
    expect($subscriber->refresh()->status)->toBe('unsubscribed');
});

test('turning newsletter preference off unsubscribes the subscriber row', function () {
    $user = User::factory()->create();
    NewsletterSubscriber::query()->create([
        'user_id' => $user->id, 'email' => $user->email, 'status' => 'subscribed', 'subscribed_at' => now(),
    ]);
    $this->actingAs($user)->post(route('settings.email-preferences'), ['newsletter' => false])->assertRedirect();
    expect(NewsletterSubscriber::query()->where('email', $user->email)->first()->status)->toBe('unsubscribed');
});

test('one-click unsubscribe POST works without a CSRF token', function () {
    $subscriber = NewsletterSubscriber::query()->create([
        'email' => 'click@example.com', 'status' => 'subscribed', 'subscribed_at' => now(),
    ]);
    // Test client bypasses CSRF anyway; this pins the route behaviour.
    $this->post(route('newsletter.unsubscribe.confirm', $subscriber->token))->assertRedirect(route('home'));
    expect($subscriber->refresh()->status)->toBe('unsubscribed');
});

test('private community post is not publicly visible', function () {
    $post = CommunityPost::factory()->create(['visibility' => 'private', 'status' => 'published']);
    $this->get(route('community.show', $post))->assertNotFound();
    $this->get(route('community.index'))->assertDontSee($post->body);
});

test('unverified user cannot create community post', function () {
    $user = User::factory()->unverified()->create();
    expect($user->can('create', CommunityPost::class))->toBeFalse();
});
