<?php

use App\Jobs\SendNewsletterCampaign;
use App\Mail\BrandedTemplateMail;
use App\Models\CourseEnrollment;
use App\Models\EmailPreference;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use App\Services\EmailAutomation;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;

test('professional from and support reply-to are configured', function () {
    expect(config('mail.from.address'))->toBe('hello@livepetalintern.com.ng')
        ->and(config('mail.reply_to.address'))->toBe('support@livepetalintern.com.ng')
        ->and(config('mail.addresses'))->toMatchArray([
            'info' => 'info@livepetalintern.com.ng',
            'peace' => 'peace@livepetalintern.com.ng',
            'careers' => 'careers@livepetalintern.com.ng',
        ]);
});

test('all branded email templates render', function () {
    $templates = ['welcome','verify-email','reset-password','course-enrolled','course-progress','quiz-result','certificate','supervisor-approval','weekly-digest','newsletter'];
    foreach ($templates as $template) {
        $html = view('emails.templates.'.$template, [
            'name' => 'Peace', 'courseTitle' => 'Laravel', 'quizTitle' => 'Laravel Quiz',
            'progress' => 50, 'score' => 8, 'total' => 10, 'passed' => true,
            'serial' => 'LIVEPETAL-2026-0001', 'heading' => 'News', 'body' => 'Hello cohort',
            'actionUrl' => 'https://livepetalintern.com.ng', 'actionLabel' => 'Open',
            'unsubscribeUrl' => 'https://livepetalintern.com.ng/newsletter/unsubscribe/token',
        ])->render();
        expect($html)->toContain('LivePetal')
            ->toContain('support@livepetalintern.com.ng');
    }
});

test('verify and reset notifications use branded templates', function () {
    $user = User::factory()->create();
    $verify = (new VerifyEmailNotification)->toMail($user);
    $reset = (new ResetPasswordNotification('token'))->toMail($user);
    expect($verify->view)->toBe('emails.templates.verify-email')
        ->and($verify->from)->toContain('hello@livepetalintern.com.ng')
        ->and($reset->view)->toBe('emails.templates.reset-password')
        ->and($reset->replyTo)->toContain('support@livepetalintern.com.ng');
});

test('welcome automation queues once and course opt-out is honoured', function () {
    Mail::fake();
    $user = User::factory()->create();
    $automation = app(EmailAutomation::class);
    expect($automation->welcome($user))->toBeTrue()
        ->and($automation->welcome($user))->toBeFalse();
    Mail::assertQueued(BrandedTemplateMail::class, 1);

    EmailPreference::forUser($user)->update(['course_updates' => false]);
    $enrollment = CourseEnrollment::factory()->create(['user_id' => $user->id]);
    expect($automation->courseEnrolled($enrollment))->toBeFalse();
    Mail::assertQueued(BrandedTemplateMail::class, 1);
});

test('visitor can subscribe and unsubscribe', function () {
    $this->post(route('newsletter.subscribe'), ['email' => 'reader@example.com'])
        ->assertRedirect()->assertSessionHas('newsletter-status');
    $subscriber = NewsletterSubscriber::query()->where('email', 'reader@example.com')->firstOrFail();
    expect($subscriber->status)->toBe('subscribed');

    $this->get($subscriber->unsubscribeUrl())->assertOk()->assertSee('Unsubscribe?');
    $this->post(route('newsletter.unsubscribe.confirm', $subscriber->token))->assertRedirect(route('home'));
    expect($subscriber->refresh()->status)->toBe('unsubscribed');
});

test('admin can draft and queue a campaign', function () {
    $admin = User::factory()->admin()->create();
    Livewire::actingAs($admin)->test('pages::admin-newsletter')
        ->set('subject', 'Cohort update')->set('heading', 'Build in public')
        ->set('body', 'New lessons are live.')->call('createDraft')->assertHasNoErrors();
    $campaign = NewsletterCampaign::query()->firstOrFail();
    expect($campaign->status)->toBe('draft');

    Queue::fake();
    Livewire::actingAs($admin)->test('pages::admin-newsletter')
        ->call('queueCampaign', $campaign->id)->assertHasNoErrors();
    expect($campaign->refresh()->status)->toBe('queued');
});

test('campaign job sends only to subscribed readers and records deliveries', function () {
    Mail::fake();
    $campaign = NewsletterCampaign::query()->create([
        'subject' => 'Update', 'heading' => 'Hello', 'body' => 'News', 'status' => 'queued',
    ]);
    NewsletterSubscriber::query()->create(['email' => 'in@example.com', 'status' => 'subscribed', 'subscribed_at' => now()]);
    NewsletterSubscriber::query()->create(['email' => 'out@example.com', 'status' => 'unsubscribed', 'unsubscribed_at' => now()]);

    (new SendNewsletterCampaign($campaign->id))->handle();

    Mail::assertQueued(BrandedTemplateMail::class, 1);
    expect($campaign->refresh()->status)->toBe('sent')
        ->and($campaign->recipients_count)->toBe(1)
        ->and($campaign->sent_count)->toBe(1)
        ->and($campaign->deliveries()->count())->toBe(1);
});

test('user can update email preferences', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->post(route('settings.email-preferences'), [
        'course_updates' => true, 'newsletter' => false,
    ])->assertRedirect();
    $preference = EmailPreference::forUser($user);
    expect($preference->course_updates)->toBeTrue()
        ->and($preference->newsletter)->toBeFalse()
        ->and($preference->weekly_digest)->toBeFalse();
});
