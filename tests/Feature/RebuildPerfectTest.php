<?php

use App\Actions\ApproveApplicant;
use App\Actions\ChangeUserRole;
use App\Enums\ReviewStatus;
use App\Enums\UserRole;
use App\Models\Cohort;
use App\Models\Course;
use App\Models\CourseCertificate;
use App\Models\Project;
use App\Models\Quiz;
use App\Models\StudentProfile;
use App\Models\User;
use Database\Seeders\InitialAdminSeeder;

test('approval provisions profile cohort placement supervisor and username', function () {
    $admin = User::factory()->admin()->create();
    $supervisor = User::factory()->supervisor()->approved()->create();
    $cohort = Cohort::factory()->create(['status' => Cohort::STATUS_ACTIVE]);
    $member = User::factory()->member()->create(['name' => 'New Intern', 'username' => null]);

    app(ApproveApplicant::class)->execute($member, $admin, $cohort->id, $supervisor->id);

    $member->refresh();

    expect($member->role)->toBe(UserRole::Student)
        ->and($member->username)->toBe('new-intern')
        ->and($member->studentProfile)->not->toBeNull()
        ->and($member->studentProfile->cohort_id)->toBe($cohort->id)
        ->and($member->studentProfile->approved_at)->not->toBeNull()
        ->and($member->placement)->not->toBeNull()
        ->and($member->placement->cohort_id)->toBe($cohort->id)
        ->and($member->placement->supervisor_id)->toBe($supervisor->id);
});

test('approval without a cohort creates one instead of dead-ending', function () {
    $admin = User::factory()->admin()->create();
    $member = User::factory()->member()->create(['username' => null]);

    app(ApproveApplicant::class)->execute($member, $admin);

    expect($member->refresh()->placement)->not->toBeNull()
        ->and(Cohort::query()->count())->toBe(1);
});

test('public portfolio hides email and location unless opted in', function () {
    $user = User::factory()->student()->create([
        'username' => 'private-intern',
        'email' => 'hidden@example.com',
    ]);
    StudentProfile::factory()->create([
        'user_id' => $user->id,
        'is_public' => true,
        'show_email' => false,
        'show_location' => false,
        'location' => 'Secret Town',
        'approved_at' => now(),
    ]);

    $this->get(route('students.show', 'private-intern'))
        ->assertOk()
        ->assertDontSee('hidden@example.com')
        ->assertDontSee('Secret Town');
});

test('editing a verified project resets verification', function () {
    $project = Project::factory()->create([
        'review_status' => ReviewStatus::Verified->value,
        'verified_at' => now(),
    ]);

    $project->update(['description' => 'Changed after verification.']);

    expect($project->refresh()->review_status)->toBe(ReviewStatus::Pending)
        ->and($project->verified_at)->toBeNull();
});

test('certificate verification page shows serial and recipient', function () {
    $certificate = CourseCertificate::factory()->create();

    $this->get(route('certificates.verify', $certificate->uuid))
        ->assertOk()
        ->assertSee($certificate->serial_number)
        ->assertSee($certificate->recipient_name);
});

test('home hides zero stats and shows founding cohort', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Peace Olamiposi Folorunso')
        ->assertSee('Goodnews')
        ->assertDontSee('Interns placed');
});

test('founding cohort page renders people and products', function () {
    $this->get(route('founding.index'))
        ->assertOk()
        ->assertSee('Peace Olamiposi Folorunso')
        ->assertSee('Heskay')
        ->assertSee('Frontend Developer · Founding intern')
        ->assertSee('/images/founding/heskay.svg')
        ->assertSee('/images/founding/kenny.svg')
        ->assertSee('Marvellous')
        ->assertSee('/images/founding/marvellous.svg')
        ->assertSee('Messianic Pen')
        ->assertSee('/images/founding/messianic-pen.svg')
        ->assertSee('/images/founding/goodnews.svg')
        ->assertSee('Salem.Edu');
});

test('student plan page creates six milestones', function () {
    $admin = User::factory()->admin()->create();
    $member = User::factory()->member()->create();
    app(ApproveApplicant::class)->execute($member, $admin);

    $this->actingAs($member->refresh())
        ->get(route('student.plan'))
        ->assertOk()
        ->assertSee('Month 1')
        ->assertSee('Month 6');

    expect($member->studentProfile->learningPlans()->first()->milestones()->count())->toBe(6);
});

test('quiz submission records a passed attempt', function () {
    $user = User::factory()->member()->create();
    $course = Course::factory()->create();
    $quiz = Quiz::query()->create([
        'course_id' => $course->id,
        'title' => 'Basics quiz',
        'pass_percentage' => 50,
        'is_published' => true,
    ]);
    $question = $quiz->questions()->create([
        'question' => 'What does SIWES document?',
        'options' => ['Real work', 'Guesswork'],
        'correct_option' => 0,
    ]);

    Livewire\Livewire::actingAs($user)
        ->test('pages::course-quiz', ['course' => $course])
        ->set('answers.'.$question->id, 0)
        ->call('submit')
        ->assertSet('lastPassed', true);

    expect($quiz->attempts()->where('user_id', $user->id)->where('passed', true)->exists())->toBeTrue();
});

test('peace is the sole super admin and only he can change roles', function () {
    $peace = User::factory()->member()->create(['email' => ChangeUserRole::SUPER_ADMIN_EMAIL]);
    $otherSuper = User::factory()->superAdmin()->create();
    $admin = User::factory()->admin()->create();
    $member = User::factory()->member()->create();

    (new InitialAdminSeeder)->run();

    expect($peace->refresh()->role)->toBe(UserRole::SuperAdmin)
        ->and($otherSuper->refresh()->role)->toBe(UserRole::Admin);

    app(ChangeUserRole::class)->execute($peace, $member, UserRole::Supervisor);
    expect($member->refresh()->role)->toBe(UserRole::Supervisor);

    expect(fn () => app(ChangeUserRole::class)->execute($admin, $member, UserRole::Admin))
        ->toThrow(Symfony\Component\HttpKernel\Exception\HttpException::class);

    expect(fn () => app(ChangeUserRole::class)->execute($peace, $member, UserRole::SuperAdmin))
        ->toThrow(Symfony\Component\HttpKernel\Exception\HttpException::class);
});

test('student can download compiled report and slides without matric number', function () {
    $admin = User::factory()->admin()->create();
    $member = User::factory()->member()->create();
    app(ApproveApplicant::class)->execute($member, $admin);
    $member->refresh();

    foreach (['pdf', 'docx', 'pptx'] as $format) {
        $this->actingAs($member)
            ->get(route('student.reports.download', $format))
            ->assertOk();
    }
});
