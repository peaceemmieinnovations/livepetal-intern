<?php

use App\Models\Course;
use App\Models\Opportunity;
use App\Models\StudentExperience;
use App\Models\StudentProfile;

it('uses classic scope methods instead of the Laravel 12 Scope attribute', function () {
    $models = glob(app_path('Models/*.php'));

    foreach ($models as $model) {
        expect(file_get_contents($model))
            ->not->toContain('#[Scope]')
            ->not->toContain('Eloquent\\Attributes\\Scope');
    }
});

it('resolves showcase scopes on Laravel 11', function () {
    expect(method_exists(Opportunity::class, 'scopePublished'))->toBeTrue()
        ->and(method_exists(Opportunity::class, 'scopeOpen'))->toBeTrue()
        ->and(method_exists(StudentProfile::class, 'scopePublicProfiles'))->toBeTrue()
        ->and(method_exists(StudentExperience::class, 'scopePublished'))->toBeTrue()
        ->and(method_exists(Course::class, 'scopePublished'))->toBeTrue();

    expect(Opportunity::query()->open()->toSql())->toContain('status')
        ->and(StudentProfile::query()->publicProfiles()->toSql())->toContain('is_public')
        ->and(StudentExperience::query()->published()->toSql())->toContain('published_at')
        ->and(Course::query()->published()->toSql())->toContain('published_at');
});
