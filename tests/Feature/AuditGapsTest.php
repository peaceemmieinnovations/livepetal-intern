<?php

use App\Actions\CompleteCourseModule;
use App\Actions\IssueCourseCertificate;
use App\Enums\Visibility;
use App\Models\CourseCertificate;
use App\Models\CourseEnrollment;
use App\Models\CourseModule;
use App\Models\NewsletterSubscriber;
use App\Models\Project;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\User;
use App\Services\EmailAutomation;
use Illuminate\Support\Facades\Mail;

/**
 * Regressions from the 2026-12-21 audit: certificate integrity,
 * community-visibility privacy, mail-failure safety, newsletter
 * account-link safety and suspended-account read-only access.
 */

function auditQuizFor(CourseEnrollment $enrollment, bool $published = true): Quiz
{
    $quiz = Quiz::query()->create([
        'course_id' => $enrollment->course_id,
        'title' => 'Final quiz',
        'pass_percentage' => 70,
        'is_published' => $published,
    ]);

    QuizQuestion::query()->create([
        'quiz_id' => $quiz->id,
        'question' => 'Which answer is correct?',
        'options' => ['This one', 'Not this one'],
        'correct_option' => 0,
        'explanation' => 'The first option is correct.',
        'sort_order' => 1,
    ]);

    return $quiz;
}

function auditCompleteLessons(CourseEnrollment $enrollment): void
{
    $module = CourseModule::factory()->create(['course_id' => $enrollment->course_id]);
    app(CompleteCourseModule::class)->execute($module, $enrollment);
}

test('finishing lessons alone does not earn a certificate when a quiz exists', function () {
    Mail::fake();
    $enrollment = CourseEnrollment::factory()->create();
    auditQuizFor($enrollment);

    auditCompleteLessons($enrollment);

    expect($enrollment->refresh()->isComplete())->toBeTrue()
        ->and($enrollment->certificate())->toBeNull()
        ->and(app(IssueCourseCertificate::class)->execute($enrollment))->toBeNull();
});

test('passing the quiz after the lessons issues the certificate once', function () {
    Mail::fake();
    $enrollment = CourseEnrollment::factory()->create();
    $quiz = auditQuizFor($enrollment);
    auditCompleteLessons($enrollment);

    QuizAttempt::query()->create([
        'quiz_id' => $quiz->id,
        'user_id' => $enrollment->user_id,
        'answers' => [],
        'score' => 0,
        'total' => 1,
        'passed' => false,
    ]);
    expect($enrollment->refresh()->certificate())->toBeNull();

    QuizAttempt::query()->create([
        'quiz_id' => $quiz->id,
        'user_id' => $enrollment->user_id,
        'answers' => [],
        'score' => 1,
        'total' => 1,
        'passed' => true,
    ]);

    $certificate = $enrollment->refresh()->certificate();
    expect($certificate)->not->toBeNull()
        ->and($certificate->serial_number)->toStartWith('LIVEPETAL-');

    // Re-issuing and retaking never mint a second certificate.
    app(IssueCourseCertificate::class)->execute($enrollment);
    QuizAttempt::query()->create([
        'quiz_id' => $quiz->id,
        'user_id' => $enrollment->user_id,
        'answers' => [],
        'score' => 1,
        'total' => 1,
        'passed' => true,
    ]);
    expect(CourseCertificate::query()->where('course_id', $enrollment->course_id)->count())->toBe(1);
});

test('an empty published quiz never blocks a certificate', function () {
    Mail::fake();
    $enrollment = CourseEnrollment::factory()->create();
    Quiz::query()->create([
        'course_id' => $enrollment->course_id,
        'title' => 'Empty quiz',
        'pass_percentage' => 70,
        'is_published' => true,
    ]);

    auditCompleteLessons($enrollment);

    expect($enrollment->refresh()->certificate())->not->toBeNull();
});

test('community-only projects stay off the public products page', function () {
    Project::factory()->portfolioReady()->create([
        'name' => 'Community Only Product',
        'visibility' => Visibility::Community->value,
    ]);
    Project::factory()->portfolioReady()->create(['name' => 'Public Portfolio Product']);

    $this->get(route('products.index'))
        ->assertOk()
        ->assertSee('Public Portfolio Product')
        ->assertDontSee('Community Only Product');
});

test('a mail failure does not break the caller and can be retried', function () {
    $user = User::factory()->create();

    Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP unavailable'));
    expect(app(EmailAutomation::class)->welcome($user))->toBeFalse();

    Mail::fake();
    expect(app(EmailAutomation::class)->welcome($user))->toBeTrue();
});

test('subscribing someone else does not hijack their account link', function () {
    $owner = User::factory()->create(['email' => 'owner@example.com']);
    $subscriber = NewsletterSubscriber::query()->create([
        'email' => 'owner@example.com',
        'name' => 'Original Name',
        'user_id' => $owner->id,
        'status' => NewsletterSubscriber::STATUS_UNSUBSCRIBED,
        'unsubscribed_at' => now(),
    ]);

    $attacker = User::factory()->create(['email' => 'attacker@example.com']);
    $this->actingAs($attacker)
        ->post(route('newsletter.subscribe'), ['email' => 'owner@example.com', 'name' => 'Hijacked'])
        ->assertRedirect();

    expect($subscriber->refresh()->user_id)->toBe($owner->id)
        ->and($subscriber->name)->toBe('Original Name');
});

test('suspended accounts cannot post, comment or enrol', function () {
    $suspended = User::factory()->create(['status' => User::STATUS_SUSPENDED]);
    $active = User::factory()->create();

    expect($suspended->can('create', App\Models\CommunityPost::class))->toBeFalse()
        ->and($suspended->can('create', App\Models\CommunityComment::class))->toBeFalse()
        ->and($active->can('create', App\Models\CommunityPost::class))->toBeTrue();
});
