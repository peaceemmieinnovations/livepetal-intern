# LivePetal AI Tutor

A lesson-grounded tutor service (`app/Services/AiTutor.php`) that tries free
AI providers in a configured order and returns the first successful answer.
If no provider is configured, or every provider fails, it returns `null` —
the UI must then say the tutor is unavailable. Never show a made-up answer
in its place.

This deliverable is the service, its config snippet, and its tests. It is
not yet wired to a route, controller, or UI.

## Setup

1. Merge the `'ai'` entry from `config-services-ai.php` into the array
   returned by `config/services.php`.
2. Set whichever of these variables you have keys for in `.env`
   (server-side only — never commit values, never expose them to the
   frontend, e.g. via a `VITE_` variable):

   | Variable | Required | Default |
   | --- | --- | --- |
   | `GEMINI_API_KEY` | For Gemini | — |
   | `GEMINI_MODEL` | No | `gemini-2.0-flash` |
   | `GROQ_API_KEY` | For Groq | — |
   | `GROQ_MODEL` | No | `llama-3.3-70b-versatile` |
   | `OPENROUTER_API_KEY` | For OpenRouter | — |
   | `OPENROUTER_MODEL` | No | `meta-llama/llama-3.3-70b-instruct:free` |
   | `AI_PROVIDER_ORDER` | No | `gemini,groq,openrouter` |

3. Clear cached config after changing `.env` (`php artisan config:clear`,
   and re-cache if production uses `config:cache`).

A provider with an empty key is skipped, so you can start with one key and
add the others later as fallbacks.

## Usage

```php
use App\Services\AiTutor;

$answer = app(AiTutor::class)->answer(
    courseTitle: $course->title,
    lessonTitle: $lesson->title,
    lessonContent: $lesson->content,
    question: $validated['question'],
    mode: $validated['mode'], // explain | example | debug | project
);

if ($answer === null) {
    // Show an honest message, e.g. "The AI tutor is unavailable right now.
    // Please try again later." Do not substitute a canned "answer".
}
```

Modes: `explain` (step-by-step explanation), `example` (one small worked
example), `debug` (likely cause + checks, no full rewrite), `project`
(small step-by-step project plan). An unknown mode falls back to `explain`.

The tutor is prompted to stay grounded in the lesson, say so when the
lesson does not cover something, never invent facts/APIs/URLs, give a hint
before a full solution for exercises, and reply concisely in plain text.
Lesson context is truncated to 6,000 characters and the question to 1,000
characters before anything is sent.

## Free provider notes

- **Gemini** (Google AI Studio key): free tier exists but quotas are
  limited and change; check the current limits in AI Studio. Requests go
  to `generativelanguage.googleapis.com/v1beta` `generateContent`, with the
  key in the `x-goog-api-key` header (not the URL, so it stays out of logs).
- **Groq**: free tier with per-minute/per-day rate limits; check the Groq
  console for current limits. OpenAI-compatible chat-completions endpoint.
- **OpenRouter**: models with a `:free` suffix cost nothing but are rate
  limited and can be withdrawn or renamed; check OpenRouter's model list
  if answers stop coming back. OpenAI-compatible chat-completions endpoint.

Free tiers are best-effort: expect `429` responses under load. That is why
providers fall through to the next one, and why `null` must be handled.
Model names and free availability change over time — if a provider starts
failing, first check the model name in its dashboard/docs, then update the
`*_MODEL` variable; no code change should be needed.

Each provider call times out after 20 seconds. With three providers down,
a request could wait up to ~60 seconds, so the UI needs a loading state,
and a queued/async call is worth considering if timeouts become common.

## Safety and rate limiting

- **Authenticated students only.** Never expose the tutor to guests; it
  spends your provider quota.
- **Throttle the endpoint** when wiring it up, e.g. Laravel's
  `throttle:10,1` middleware (10 requests/minute) keyed per user, plus a
  daily cap if free-tier quota runs out. Tune to the quota you actually
  have. (Not implemented here — there is no route yet.)
- **Validate input server-side**: `mode` in
  `explain,example,debug,project`; `question` required string, max 1,000
  characters. The service also truncates, but validation gives the student
  a clear error instead of a silently shortened question.
- **Keys stay server-side.** They are sent only as request headers, are
  never logged by this service, and never appear in responses. If a key is
  ever pasted into chat, a commit, or a screenshot, rotate it in the
  provider dashboard.
- **Don't log prompts/answers by default.** Student questions may contain
  personal details. If you add logging for abuse review, log metadata
  (user id, mode, provider, success/failure) — not keys, and think twice
  about storing question text.
- **Only send lesson content + the question.** No student names, emails, or
  other personal data go to providers.
- **Academic integrity:** the prompt asks for hints before full solutions
  on exercises. That is a nudge, not a guarantee — don't use the tutor as
  the only guard for graded work, and don't offer it during exams/quizzes
  unless that is an explicit product decision.
- **Prompt injection:** lesson text and questions are treated as material
  to discuss, not instructions, and the prompt forbids revealing
  instructions or keys. Model behaviour is never fully predictable, so the
  real protection is that the service holds no secrets beyond the header
  keys and takes no actions on the model's behalf.

## Tests

`tests/Feature/AiTutorTest.php` (Pest, HTTP faked — no real keys or network
needed): no keys returns `null` and sends nothing; Gemini success returns
its text with the key in a header, not the URL; a failing provider falls
through to the next; configured order is respected; all providers failing
returns an honest `null`; lesson/question truncation; empty question
short-circuits.
