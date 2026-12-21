<?php

use App\Services\AiImage;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config([
        'services.ai_image.order' => ['gemini', 'cloudflare', 'openrouter', 'pollinations'],
        'services.ai_image.gemini' => ['key' => null, 'model' => 'gemini-2.5-flash-image'],
        'services.ai_image.cloudflare' => [
            'account_id' => null,
            'key' => null,
            'model' => '@cf/black-forest-labs/flux-1-schnell',
        ],
        'services.ai_image.openrouter' => [
            'key' => null,
            'model' => 'bytedance-seed/seedream-4.5:free',
        ],
        'services.ai_image.pollinations' => [
            'key' => null,
            'model' => 'flux',
            'classic' => false,
        ],
    ]);
});

function fakeAiImagePng(): string
{
    return "\x89PNG\r\n\x1a\n".str_repeat("\x00", 32);
}

function fakeAiImageJpeg(): string
{
    return "\xFF\xD8\xFF\xE0".str_repeat("\x00", 32);
}

it('returns null and sends nothing when no provider is configured', function () {
    Http::fake();

    expect(app(AiImage::class)->generate('A student coding'))->toBeNull();

    Http::assertNothingSent();
});

it('returns null for an empty prompt without calling a provider', function () {
    config(['services.ai_image.gemini.key' => 'test-gemini-key']);
    Http::fake();

    expect(app(AiImage::class)->generate('   '))->toBeNull();

    Http::assertNothingSent();
});

it('returns the Gemini image with the key in a header, not the URL', function () {
    config(['services.ai_image.gemini.key' => 'test-gemini-key']);

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [[
                'content' => ['parts' => [
                    ['text' => 'Here you go.'],
                    ['inlineData' => [
                        'mimeType' => 'image/png',
                        'data' => base64_encode(fakeAiImagePng()),
                    ]],
                ]],
            ]],
        ]),
    ]);

    $image = app(AiImage::class)->generate('A student coding', 1024, 1024);

    expect($image['contents'])->toBe(fakeAiImagePng())
        ->and($image['mime_type'])->toBe('image/png')
        ->and($image['provider'])->toBe('gemini')
        ->and($image['watermarked'])->toBeFalse();

    Http::assertSent(function (Request $request) {
        return str_contains($request->url(), '/v1beta/models/gemini-2.5-flash-image:generateContent')
            && $request->hasHeader('x-goog-api-key', 'test-gemini-key')
            && ! str_contains($request->url(), 'test-gemini-key')
            && $request->data()['generationConfig']['responseModalities'] === ['TEXT', 'IMAGE'];
    });
});

it('falls through from Gemini to Cloudflare FLUX', function () {
    config([
        'services.ai_image.gemini.key' => 'test-gemini-key',
        'services.ai_image.cloudflare.account_id' => 'testaccount123',
        'services.ai_image.cloudflare.key' => 'test-cloudflare-token',
    ]);

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response(['error' => 'nope'], 500),
        'api.cloudflare.com/*' => Http::response([
            'success' => true,
            'result' => ['image' => base64_encode(fakeAiImageJpeg())],
        ]),
    ]);

    $image = app(AiImage::class)->generate('A graduation celebration');

    expect($image['provider'])->toBe('cloudflare')
        ->and($image['mime_type'])->toBe('image/jpeg')
        ->and($image['model'])->toBe('@cf/black-forest-labs/flux-1-schnell');

    Http::assertSent(function (Request $request) {
        return str_contains(
            $request->url(),
            '/accounts/testaccount123/ai/run/@cf/black-forest-labs/flux-1-schnell',
        )
            && $request->hasHeader('Authorization', 'Bearer test-cloudflare-token')
            && ! str_contains($request->url(), 'test-cloudflare-token')
            && $request->data()['prompt'] === 'A graduation celebration';
    });
});

it('skips Cloudflare when only half its credentials are set', function () {
    config([
        'services.ai_image.cloudflare.account_id' => 'testaccount123',
        'services.ai_image.openrouter.key' => 'test-openrouter-key',
    ]);

    Http::fake([
        'api.cloudflare.com/*' => Http::response([], 500),
        'openrouter.ai/*' => Http::response([
            'data' => [[
                'b64_json' => base64_encode(fakeAiImagePng()),
                'media_type' => 'image/png',
            ]],
        ]),
    ]);

    $image = app(AiImage::class)->generate('A laptop on a desk');

    expect($image['provider'])->toBe('openrouter')
        ->and($image['model'])->toBe('bytedance-seed/seedream-4.5:free');

    Http::assertNotSent(fn (Request $request) => str_contains($request->url(), 'api.cloudflare.com'));
    Http::assertSent(function (Request $request) {
        return $request->url() === 'https://openrouter.ai/api/v1/images'
            && $request->hasHeader('Authorization', 'Bearer test-openrouter-key')
            && ! str_contains($request->url(), 'test-openrouter-key')
            && $request->data()['model'] === 'bytedance-seed/seedream-4.5:free';
    });
});

it('falls through to keyed Pollinations and marks it clean', function () {
    config([
        'services.ai_image.openrouter.key' => 'test-openrouter-key',
        'services.ai_image.pollinations.key' => 'test-pollinations-key',
    ]);

    Http::fake([
        'openrouter.ai/*' => Http::response([], 429),
        'gen.pollinations.ai/*' => Http::response(
            fakeAiImageJpeg(),
            200,
            ['Content-Type' => 'image/jpeg'],
        ),
    ]);

    $image = app(AiImage::class)->generate('A mentor teaching students');

    expect($image['provider'])->toBe('pollinations')
        ->and($image['watermarked'])->toBeFalse();

    Http::assertSent(function (Request $request) {
        return str_contains($request->url(), 'gen.pollinations.ai/image/')
            && $request->hasHeader('Authorization', 'Bearer test-pollinations-key')
            && ! str_contains($request->url(), 'test-pollinations-key');
    });
});

it('uses watermarked Pollinations classic only when explicitly enabled', function () {
    config(['services.ai_image.pollinations.classic' => true]);

    Http::fake([
        'image.pollinations.ai/*' => Http::response(
            fakeAiImageJpeg(),
            200,
            ['Content-Type' => 'image/jpeg'],
        ),
    ]);

    $image = app(AiImage::class)->generate('An emergency illustration');

    expect($image['provider'])->toBe('pollinations')
        ->and($image['model'])->toBe('classic')
        ->and($image['watermarked'])->toBeTrue();
});

it('tries providers in the configured order', function () {
    config([
        'services.ai_image.order' => ['cloudflare', 'gemini'],
        'services.ai_image.gemini.key' => 'test-gemini-key',
        'services.ai_image.cloudflare.account_id' => 'testaccount123',
        'services.ai_image.cloudflare.key' => 'test-cloudflare-token',
    ]);

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [['content' => ['parts' => [
                ['inlineData' => ['data' => base64_encode(fakeAiImagePng())]],
            ]]]],
        ]),
        'api.cloudflare.com/*' => Http::response([
            'result' => ['image' => base64_encode(fakeAiImageJpeg())],
        ]),
    ]);

    expect(app(AiImage::class)->generate('Order matters')['provider'])->toBe('cloudflare');
});

it('returns an honest null when every provider fails or lies', function () {
    config([
        'services.ai_image.gemini.key' => 'test-gemini-key',
        'services.ai_image.cloudflare.account_id' => 'testaccount123',
        'services.ai_image.cloudflare.key' => 'test-cloudflare-token',
        'services.ai_image.openrouter.key' => 'test-openrouter-key',
        'services.ai_image.pollinations.key' => 'test-pollinations-key',
    ]);

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([], 500),
        // A 200 carrying an HTML error page is not an image.
        'api.cloudflare.com/*' => Http::response('<html>oops</html>', 200),
        'openrouter.ai/*' => Http::response(['data' => [['b64_json' => 'not-base64!!']]]),
        'gen.pollinations.ai/*' => Http::response('slow down', 429),
    ]);

    expect(app(AiImage::class)->generate('Anything'))->toBeNull();
});
