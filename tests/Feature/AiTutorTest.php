<?php

use App\Services\AiTutor;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config([
        'services.ai.order' => ['gemini', 'groq', 'openrouter'],
        'services.ai.gemini' => ['key' => null, 'model' => 'gemini-2.0-flash'],
        'services.ai.groq' => ['key' => null, 'model' => 'llama-3.3-70b-versatile'],
        'services.ai.openrouter' => ['key' => null, 'model' => 'meta-llama/llama-3.3-70b-instruct:free'],
    ]);
});

function askTutor(string $question = 'What is a variable?', string $mode = 'explain'): ?string
{
    return app(AiTutor::class)->answer(
        'Web Basics',
        'Variables',
        'A variable stores a value you can reuse later.',
        $question,
        $mode,
    );
}

it('returns null and sends nothing when no provider key is configured', function () {
    Http::fake();

    expect(askTutor())->toBeNull();

    Http::assertNothingSent();
});

it('returns the Gemini answer when Gemini succeeds', function () {
    config(['services.ai.gemini.key' => 'test-gemini-key']);

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => ['parts' => [['text' => 'A variable is a named box for a value.']]],
            ]],
        ]),
    ]);

    expect(askTutor())->toBe('A variable is a named box for a value.');

    Http::assertSent(function (Request $request) {
        return str_contains($request->url(), '/v1beta/models/gemini-2.0-flash:generateContent')
            && $request->hasHeader('x-goog-api-key', 'test-gemini-key')
            && ! str_contains($request->url(), 'test-gemini-key')
            && str_contains($request->data()['contents'][0]['parts'][0]['text'], 'What is a variable?')
            && str_contains($request->data()['contents'][0]['parts'][0]['text'], 'A variable stores a value');
    });
});

it('falls through to the next provider when the first one fails', function () {
    config([
        'services.ai.gemini.key' => 'test-gemini-key',
        'services.ai.groq.key' => 'test-groq-key',
    ]);

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response(['error' => 'nope'], 500),
        'api.groq.com/*' => Http::response([
            'choices' => [[
                'message' => ['content' => 'Think of a variable as a labelled shelf.'],
            ]],
        ]),
    ]);

    expect(askTutor())->toBe('Think of a variable as a labelled shelf.');
});

it('tries providers in the configured order', function () {
    config([
        'services.ai.order' => ['groq', 'gemini'],
        'services.ai.gemini.key' => 'test-gemini-key',
        'services.ai.groq.key' => 'test-groq-key',
    ]);

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [['content' => ['parts' => [['text' => 'From Gemini.']]]]],
        ]),
        'api.groq.com/*' => Http::response([
            'choices' => [['message' => ['content' => 'From Groq.']]],
        ]),
    ]);

    expect(askTutor())->toBe('From Groq.');
});

it('returns an honest null when every configured provider fails', function () {
    config([
        'services.ai.gemini.key' => 'test-gemini-key',
        'services.ai.groq.key' => 'test-groq-key',
        'services.ai.openrouter.key' => 'test-openrouter-key',
    ]);

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([], 500),
        'api.groq.com/*' => Http::response([], 429),
        'openrouter.ai/*' => Http::response([
            'choices' => [['message' => ['content' => '   ']]],
        ]),
    ]);

    expect(askTutor())->toBeNull();
});

it('truncates the lesson context and question before sending', function () {
    config(['services.ai.gemini.key' => 'test-gemini-key']);

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [['content' => ['parts' => [['text' => 'Answer.']]]]],
        ]),
    ]);

    app(AiTutor::class)->answer(
        'Web Basics',
        'Variables',
        str_repeat('a', 7000),
        str_repeat('b', 2000),
        'debug',
    );

    Http::assertSent(function (Request $request) {
        $sent = $request->data()['contents'][0]['parts'][0]['text'];

        return ! str_contains($sent, str_repeat('a', 6001))
            && ! str_contains($sent, str_repeat('b', 1001))
            && str_contains($sent, 'Mode: debug');
    });
});

it('returns null for an empty question without calling a provider', function () {
    config(['services.ai.gemini.key' => 'test-gemini-key']);
    Http::fake();

    expect(askTutor('   '))->toBeNull();

    Http::assertNothingSent();
});
