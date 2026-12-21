<?php

use App\Models\Course;
use App\Models\StudentExperience;
use App\Models\User;

it('uses classic fillable and hidden properties instead of Laravel 12 attributes', function () {
    $models = glob(app_path('Models/*.php'));

    expect($models)->not->toBeEmpty();

    foreach ($models as $model) {
        expect(file_get_contents($model))
            ->not->toContain('#[Fillable')
            ->not->toContain('#[Hidden')
            ->not->toContain('Eloquent\\Attributes\\Fillable')
            ->not->toContain('Eloquent\\Attributes\\Hidden')
            ->toContain('protected $fillable');
    }
});

it('resolves mass assignment and hidden attributes on Laravel 11', function () {
    expect((new User)->getFillable())->toContain('name', 'email', 'password')
        ->and((new User)->getHidden())->toBe([
            'password',
            'two_factor_secret',
            'two_factor_recovery_codes',
            'remember_token',
        ])
        ->and((new Course)->getFillable())->not->toBeEmpty()
        ->and((new StudentExperience)->getFillable())->toContain('student_profile_id', 'title', 'status');

    $user = new User;
    $user->forceFill([
        'name' => 'Peace',
        'email' => 'peace@example.com',
        'password' => 'secret-password',
        'remember_token' => 'secret-token',
    ]);

    expect($user->toArray())
        ->not->toHaveKey('password')
        ->not->toHaveKey('remember_token');
});
