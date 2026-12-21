# LivePetal AI Images

A free-provider image service (`app/Services/AiImage.php`, mirroring
`AiTutor`) that tries trusted providers in a configured order and returns
the first real image. If nothing is configured, or every provider fails,
it returns `null` — the UI must then say image generation is unavailable.
Never substitute a stock photo or placeholder and call it generated.

This deliverable is the service, its config, and its tests. It is not yet
wired to a route, controller, or UI.

## Chain (default order)

| # | Provider | Default model | Free route | Notes |
| --- | --- | --- | --- | --- |
| 1 | Gemini | `gemini-2.5-flash-image` | Reuses the AiTutor `GEMINI_API_KEY` | Image quota on the free tier is limited and changes; generated images carry Google's SynthID watermark |
| 2 | Cloudflare Workers AI | `@cf/black-forest-labs/flux-1-schnell` | 10,000 neurons/day free, resets daily | Best free route: FLUX.1 schnell is Apache-2.0, no card needed |
| 3 | OpenRouter | `bytedance-seed/seedream-4.5:free` | `:free` model, roughly 50 requests/day | Reuses the AiTutor `OPENROUTER_API_KEY`; keep a `:free` model or it stops being free |
| 4 | Pollinations | `flux` | Keyed Quest route | Clean (no watermark) with a key; see emergency classic below |

Change the order with `AI_IMAGE_PROVIDER_ORDER` (comma-separated subset of
`gemini,cloudflare,openrouter,pollinations`). A provider with no key is
skipped, so one key is enough to start and the rest are fallbacks.

### Pollinations classic (emergency only)

Without a key, Pollinations' classic route
(`image.pollinations.ai/prompt/...`) still answers, but every image
carries the Pollinations watermark, output is size-capped, and it is
throttled to roughly one image per 45 seconds per IP. It is **off by
default** so "nothing configured" honestly returns `null`. Enable it
only as a deliberate emergency fallback:

```dotenv
AI_IMAGE_POLLINATIONS_CLASSIC=true
```

Results from classic come back with `'watermarked' => true`; never
present them as clean artwork.

### Deliberately not included

- **AI Horde** — free, but volunteer workers see the prompts and the
  generated images. That privacy trade-off needs Peace's explicit
  approval before it is ever added, and only as a last resort.
- **Hugging Face / Together** — their free image-generation tiers are
  gone; adding them would be a paid dependency in disguise.
- **Lovable** — LivePetal Intern is Laravel on cPanel, not
  Lovable-hosted, so there is no Lovable AI gateway to call. No fake
  dependency was added.

## Setup — Peace only

Keys go **only** into the server `.env` on cPanel (or your local `.env`
for testing). Never paste a key into chat, a commit, a screenshot, or a
`VITE_` variable. If a key is ever exposed, rotate it in that provider's
dashboard.

1. **Cloudflare (do this one first — it is the strongest free route)**
   - Sign in at dash.cloudflare.com (free account, no domain or card).
   - Left sidebar: **AI → Workers AI → Use REST API**.
   - **Create a Workers AI API Token** (the template already has the
     right Workers AI Read/Edit permissions), create it, and copy the
     token — it is shown once.
   - Copy the **Account ID** shown on the same screen.
   - In the server `.env` set `CLOUDFLARE_ACCOUNT_ID=` and
     `CLOUDFLARE_API_TOKEN=` to those two values.
2. **Gemini / OpenRouter** — nothing new if the AiTutor keys are already
   set: `GEMINI_API_KEY` and `OPENROUTER_API_KEY` are reused. Only the
   image models are separate (`GEMINI_IMAGE_MODEL`,
   `OPENROUTER_IMAGE_MODEL`), and the defaults are already free ones.
3. **Pollinations (optional)** — create a key at enter.pollinations.ai
   (Quest/free tier) and set `POLLINATIONS_API_KEY=` in the server
   `.env`. Leave it empty to skip Pollinations entirely.
4. After editing `.env`, clear cached config:
   `php artisan config:clear` (and re-cache if production uses
   `config:cache`).

All variables are listed with placeholders in `.env.example`.

## Usage

```php
use App\Services\AiImage;
use Illuminate\Support\Facades\Storage;

$image = app(AiImage::class)->generate(
    prompt: 'Nigerian students collaborating around a laptop, warm light',
    width: 1024,
    height: 1024,
);

if ($image === null) {
    // Show an honest message, e.g. "Image generation is unavailable
    // right now. Please try again later."
} else {
    // $image = [
    //   'contents'    => raw image bytes (already verified as an image),
    //   'mime_type'   => 'image/png' | 'image/jpeg' | ... (sniffed),
    //   'provider'    => 'gemini' | 'cloudflare' | 'openrouter' | 'pollinations',
    //   'model'       => model that actually answered,
    //   'watermarked' => true only for Pollinations classic,
    // ]
    $extension = str_contains($image['mime_type'], 'png') ? 'png' : 'jpg';
    Storage::disk('public')->put("ai/{$name}.{$extension}", $image['contents']);
}
```

Prompts are truncated to 2,000 characters; width/height are clamped to
256–2048 (Cloudflare FLUX schnell always returns 1024×1024; Gemini and
OpenRouter receive the nearest standard aspect ratio). Each provider
call times out after 60 seconds (10s to connect), so with several
providers down a request can wait minutes — wire this behind a queued
job or a clear loading state, not a bare synchronous page load.

## Safety

- **Authenticated users only, throttled.** Never expose generation to
  guests; it spends free quota that then fails for everyone. When wiring
  a route, add per-user throttling plus a daily cap.
- **Keys stay server-side.** They are sent only as request headers
  (`x-goog-api-key` / `Authorization: Bearer`), never in a URL, never
  logged by this service, and never returned to callers.
- **Output is verified.** Returned bytes must sniff as PNG/JPEG/GIF/WebP
  and be under 15 MB, whatever the provider claims — an HTML error page
  is treated as a failure and the chain falls through.
- **No provider URLs are fetched.** Only inline/base64 or directly
  streamed image bytes are accepted, so a provider cannot make the
  server request an arbitrary address.
- **Prompts leave the server.** Send only the image prompt — no student
  names, emails, or other personal data. Review generated images before
  publishing them publicly; free models can produce wrong text, extra
  fingers, or off-brand results.
- **Free tiers are best-effort.** Expect `429`s when a daily allowance
  runs out; that is exactly what the fallback chain and the honest
  `null` are for. Model names and free availability change — if a
  provider starts failing, check its dashboard/model list and update the
  `*_IMAGE_MODEL` variable; no code change should be needed.

## Tests

`tests/Feature/AiImageTest.php` (Pest, HTTP faked — no real keys or
network needed): nothing configured returns `null` and sends nothing;
empty prompt short-circuits; Gemini success with the key in a header,
not the URL; Gemini failure falls through to Cloudflare FLUX; half-set
Cloudflare credentials are skipped in favour of OpenRouter's dedicated
`/images` endpoint; OpenRouter failure falls through to keyed
Pollinations (clean); watermarked Pollinations classic only when
explicitly enabled; configured order is respected; and every provider
failing — including a 200 carrying HTML and invalid base64 — returns an
honest `null`.
