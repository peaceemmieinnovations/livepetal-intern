<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Trusted free-provider AI image generation with fallback.
 *
 * Providers are tried in the order given by config('services.ai_image.order')
 * (default: gemini, cloudflare, openrouter, pollinations). A provider with
 * no key configured is skipped — Pollinations' keyless "classic" route is
 * only used when it is explicitly enabled, because it watermarks output.
 * Returns null when nothing is configured or every configured provider
 * fails, so callers show an honest "image unavailable" message instead of
 * a placeholder passed off as generated.
 *
 * API keys are only ever sent as request headers. They are never logged,
 * put in a URL, or included in any returned value.
 *
 * Deliberately not included: AI Horde (volunteer workers see prompts and
 * generated images, which is a privacy trade-off Peace has not approved),
 * Hugging Face / Together (their free image tiers are gone), and Lovable
 * (this app is Laravel on cPanel, not Lovable-hosted).
 */
class AiImage
{
    private const PROMPT_LIMIT = 2000;

    private const TIMEOUT_SECONDS = 60;

    private const CONNECT_TIMEOUT_SECONDS = 10;

    /** Reject anything larger than this, whatever a provider claims. */
    private const MAX_BYTES = 15 * 1024 * 1024;

    /** Used only if a model is left empty in config/.env. */
    private const DEFAULT_MODELS = [
        'gemini' => 'gemini-2.5-flash-image',
        'cloudflare' => '@cf/black-forest-labs/flux-1-schnell',
        'openrouter' => 'bytedance-seed/seedream-4.5:free',
        'pollinations' => 'flux',
    ];

    /**
     * Generate one image from a prompt.
     *
     * @return array{contents: string, mime_type: string, provider: string, model: string, watermarked: bool}|null
     *         Raw image bytes plus metadata, or null when unavailable.
     *         Callers store `contents` themselves (e.g. Storage::put) and
     *         must not present a `watermarked` result as clean artwork.
     */
    public function generate(string $prompt, int $width = 1024, int $height = 1024): ?array
    {
        $prompt = trim(mb_substr(trim($prompt), 0, self::PROMPT_LIMIT));

        if ($prompt === '') {
            return null;
        }

        $width = max(256, min(2048, $width));
        $height = max(256, min(2048, $height));

        foreach ($this->providerOrder() as $provider) {
            try {
                $image = match ($provider) {
                    'gemini' => $this->fromGemini($prompt, $width, $height),
                    'cloudflare' => $this->fromCloudflare($prompt),
                    'openrouter' => $this->fromOpenRouter($prompt, $width, $height),
                    'pollinations' => $this->fromPollinations($prompt, $width, $height),
                    default => null,
                };
            } catch (Throwable) {
                // Deliberately not logged: exception messages can contain
                // request details. Fall through to the next provider.
                $image = null;
            }

            if ($image !== null) {
                return $image;
            }
        }

        return null;
    }

    /**
     * Provider names in the order they should be tried.
     *
     * @return list<string>
     */
    private function providerOrder(): array
    {
        $known = ['gemini', 'cloudflare', 'openrouter', 'pollinations'];
        $configured = config('services.ai_image.order');

        if (is_string($configured)) {
            $configured = explode(',', $configured);
        }

        if (is_array($configured) && $configured !== []) {
            $order = array_values(array_unique(array_filter(
                array_map(
                    fn ($provider) => strtolower(trim((string) $provider)),
                    $configured,
                ),
                fn (string $provider) => in_array($provider, $known, true),
            )));

            if ($order !== []) {
                return $order;
            }
        }

        return $known;
    }

    private function setting(string $provider, string $key): string
    {
        $config = config("services.ai_image.{$provider}");

        return is_array($config) ? trim((string) ($config[$key] ?? '')) : '';
    }

    private function model(string $provider): string
    {
        $model = $this->setting($provider, 'model');

        return $model !== '' ? $model : (self::DEFAULT_MODELS[$provider] ?? '');
    }

    /**
     * Validate raw bytes really are an image before trusting a provider.
     * The sniffed type wins over any claimed mime type, so an HTML error
     * page can never be stored or served as a generated image.
     *
     * @return array{contents: string, mime_type: string, provider: string, model: string, watermarked: bool}|null
     */
    private function result(string $bytes, string $provider, string $model, bool $watermarked = false): ?array
    {
        if ($bytes === '' || strlen($bytes) > self::MAX_BYTES) {
            return null;
        }

        $mime = match (true) {
            str_starts_with($bytes, "\x89PNG\r\n\x1a\n") => 'image/png',
            str_starts_with($bytes, "\xFF\xD8\xFF") => 'image/jpeg',
            str_starts_with($bytes, 'GIF87a'), str_starts_with($bytes, 'GIF89a') => 'image/gif',
            strlen($bytes) > 12
                && substr($bytes, 0, 4) === 'RIFF'
                && substr($bytes, 8, 4) === 'WEBP' => 'image/webp',
            default => null,
        };

        if ($mime === null) {
            return null;
        }

        return [
            'contents' => $bytes,
            'mime_type' => $mime,
            'provider' => $provider,
            'model' => $model,
            'watermarked' => $watermarked,
        ];
    }

    private function fromBase64(mixed $encoded, string $provider, string $model): ?array
    {
        if (! is_string($encoded) || trim($encoded) === '') {
            return null;
        }

        // Accept a data URI as well as bare base64; never fetch a URL a
        // provider hands back (that would be a server-side request to an
        // address we do not control).
        if (str_starts_with($encoded, 'data:')) {
            $comma = strpos($encoded, ',');
            $encoded = $comma === false ? '' : substr($encoded, $comma + 1);
        }

        $bytes = base64_decode($encoded, true);

        return $bytes === false ? null : $this->result($bytes, $provider, $model);
    }

    private function aspectRatio(int $width, int $height): string
    {
        $ratios = [
            '1:1' => 1.0, '4:3' => 4 / 3, '3:4' => 3 / 4, '3:2' => 3 / 2,
            '2:3' => 2 / 3, '16:9' => 16 / 9, '9:16' => 9 / 16,
        ];
        $target = $width / max(1, $height);
        $best = '1:1';
        $bestDiff = PHP_FLOAT_MAX;

        foreach ($ratios as $label => $value) {
            $diff = abs($value - $target);
            if ($diff < $bestDiff) {
                $bestDiff = $diff;
                $best = $label;
            }
        }

        return $best;
    }

    private function fromGemini(string $prompt, int $width, int $height): ?array
    {
        $key = $this->setting('gemini', 'key');
        $model = preg_replace('#^models/#', '', $this->model('gemini')) ?? '';

        if ($key === '' || $model === '') {
            return null;
        }

        /** @var Response $response */
        $response = Http::timeout(self::TIMEOUT_SECONDS)
            ->connectTimeout(self::CONNECT_TIMEOUT_SECONDS)
            ->acceptJson()
            ->withHeaders(['x-goog-api-key' => $key])
            ->post(
                'https://generativelanguage.googleapis.com/v1beta/models/'
                .rawurlencode($model).':generateContent',
                [
                    'contents' => [
                        ['role' => 'user', 'parts' => [['text' => $prompt]]],
                    ],
                    'generationConfig' => [
                        'responseModalities' => ['TEXT', 'IMAGE'],
                        'imageConfig' => ['aspectRatio' => $this->aspectRatio($width, $height)],
                    ],
                ],
            );

        if (! $response->successful()) {
            return null;
        }

        $parts = $response->json('candidates.0.content.parts');

        if (! is_array($parts)) {
            return null;
        }

        foreach ($parts as $part) {
            if (! is_array($part)) {
                continue;
            }
            // REST returns inlineData; some gateways use inline_data.
            $data = $part['inlineData']['data'] ?? $part['inline_data']['data'] ?? null;
            $image = $this->fromBase64($data, 'gemini', $model);
            if ($image !== null) {
                return $image;
            }
        }

        return null;
    }

    private function fromCloudflare(string $prompt): ?array
    {
        $accountId = $this->setting('cloudflare', 'account_id');
        $token = $this->setting('cloudflare', 'key');
        $model = $this->model('cloudflare');

        // Account id and model go in the URL path, so only allow the
        // characters real values use — never let config inject a path.
        if ($token === ''
            || ! preg_match('/^[A-Za-z0-9_-]+$/', $accountId)
            || ! preg_match('#^[A-Za-z0-9@/_.\-:]+$#', $model)) {
            return null;
        }

        /** @var Response $response */
        $response = Http::timeout(self::TIMEOUT_SECONDS)
            ->connectTimeout(self::CONNECT_TIMEOUT_SECONDS)
            ->acceptJson()
            ->withToken($token)
            ->post(
                "https://api.cloudflare.com/client/v4/accounts/{$accountId}/ai/run/{$model}",
                ['prompt' => $prompt, 'steps' => 4],
            );

        if (! $response->successful()) {
            return null;
        }

        // FLUX schnell answers JSON with base64 in result.image; some
        // Workers AI image models stream the image bytes directly.
        $image = $this->fromBase64($response->json('result.image'), 'cloudflare', $model);

        return $image ?? $this->result($response->body(), 'cloudflare', $model);
    }

    private function fromOpenRouter(string $prompt, int $width, int $height): ?array
    {
        $key = $this->setting('openrouter', 'key');
        $model = $this->model('openrouter');

        if ($key === '' || $model === '') {
            return null;
        }

        // Dedicated images endpoint: image-only models such as Seedream
        // do not answer on chat/completions. Only :free models belong in
        // OPENROUTER_IMAGE_MODEL if this must stay free.
        /** @var Response $response */
        $response = Http::timeout(self::TIMEOUT_SECONDS)
            ->connectTimeout(self::CONNECT_TIMEOUT_SECONDS)
            ->acceptJson()
            ->withToken($key)
            ->post('https://openrouter.ai/api/v1/images', [
                'model' => $model,
                'prompt' => $prompt,
                'aspect_ratio' => $this->aspectRatio($width, $height),
            ]);

        if (! $response->successful()) {
            return null;
        }

        $image = $this->fromBase64($response->json('data.0.b64_json'), 'openrouter', $model);
        if ($image !== null) {
            return $image;
        }

        // Chat-shaped fallback some routes still return: a data URI in
        // choices[].message.images[].image_url.url (never a fetched URL).
        $images = $response->json('choices.0.message.images');

        if (is_array($images)) {
            foreach ($images as $entry) {
                $url = is_array($entry) ? ($entry['image_url']['url'] ?? null) : null;
                if (is_string($url) && str_starts_with($url, 'data:')) {
                    $image = $this->fromBase64($url, 'openrouter', $model);
                    if ($image !== null) {
                        return $image;
                    }
                }
            }
        }

        return null;
    }

    private function fromPollinations(string $prompt, int $width, int $height): ?array
    {
        $key = $this->setting('pollinations', 'key');
        $model = $this->model('pollinations');
        $classic = filter_var(
            config('services.ai_image.pollinations.classic'),
            FILTER_VALIDATE_BOOLEAN,
        );

        if ($key !== '') {
            // Keyed (Quest) route: no watermark, key in the header only.
            $url = 'https://gen.pollinations.ai/image/'.rawurlencode($prompt)
                .'?'.http_build_query([
                    'model' => $model,
                    'width' => $width,
                    'height' => $height,
                ]);

            /** @var Response $response */
            $response = Http::timeout(self::TIMEOUT_SECONDS)
                ->connectTimeout(self::CONNECT_TIMEOUT_SECONDS)
                ->withToken($key)
                ->get($url);

            return $response->successful()
                ? $this->result($response->body(), 'pollinations', $model)
                : null;
        }

        if (! $classic) {
            // Keyless classic is an emergency route with a watermark and
            // tight rate limits; it stays off unless Peace enables it, so
            // "nothing configured" still honestly returns null.
            return null;
        }

        $url = 'https://image.pollinations.ai/prompt/'.rawurlencode($prompt)
            .'?'.http_build_query(['width' => $width, 'height' => $height]);

        /** @var Response $response */
        $response = Http::timeout(self::TIMEOUT_SECONDS)
            ->connectTimeout(self::CONNECT_TIMEOUT_SECONDS)
            ->get($url);

        return $response->successful()
            ? $this->result($response->body(), 'pollinations', 'classic', watermarked: true)
            : null;
    }
}
