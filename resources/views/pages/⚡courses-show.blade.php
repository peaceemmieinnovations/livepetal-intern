<?php

use App\Actions\CompleteCourseModule;
use App\Enums\ContentStatus;
use App\Models\Course;
use App\Services\AiTutor;
use App\Services\EmailAutomation;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

new class extends Component
{
    public Course $course;

    public string $tutorQuestion = '';

    public string $tutorMode = 'explain';

    public ?string $tutorAnswer = null;

    public ?string $tutorError = null;

    public ?int $tutorModuleId = null;

    public function mount(Course $course): void
    {
        abort_unless($course->status === ContentStatus::Published, 404);
        $this->course = $course->load(['skill', 'author']);
    }

    public function enroll(): void
    {
        if (! auth()->check()) {
            $this->redirect(route('login'));
            return;
        }
        $this->authorize('enroll', $this->course);
        if ($this->course->enrollmentFor(auth()->user()) === null) {
            $enrollment = auth()->user()->courseEnrollments()->create([
                'course_id' => $this->course->id,
                'enrolled_at' => now(),
                'started_at' => now(),
                'progress_percent' => 0,
            ]);
            app(EmailAutomation::class)->courseEnrolled($enrollment);
        }
    }

    public function completeModule(int $moduleId): void
    {
        if (! auth()->check()) {
            $this->redirect(route('login'));
            return;
        }
        $enrollment = $this->course->enrollmentFor(auth()->user());
        abort_unless($enrollment !== null, 403);
        $this->authorize('complete', $enrollment);
        $module = $this->course->publishedModules()->findOrFail($moduleId);
        app(CompleteCourseModule::class)->execute($module, $enrollment);
    }

    public function askTutor(int $moduleId): void
    {
        if (! auth()->check()) {
            $this->redirect(route('login'));
            return;
        }

        $this->validate([
            'tutorQuestion' => ['required', 'string', 'min:3', 'max:1000'],
            'tutorMode' => ['required', 'in:explain,example,debug,project'],
        ]);

        $this->tutorModuleId = $moduleId;
        $this->tutorAnswer = null;
        $this->tutorError = null;

        $key = 'ai-tutor:'.auth()->id();
        if (RateLimiter::tooManyAttempts($key, 10)) {
            $this->tutorError = __('AI tutor limit reached for this hour. Try the lesson exercise, or ask in the community.');
            return;
        }
        RateLimiter::hit($key, 3600);

        $module = $this->course->publishedModules()->findOrFail($moduleId);
        $answer = app(AiTutor::class)->answer(
            $this->course->title,
            $module->title,
            (string) $module->content,
            $this->tutorQuestion,
            $this->tutorMode,
        );

        if ($answer === null) {
            $this->tutorError = __('AI help is not configured yet. Ask in the community and a mentor will help.');
            return;
        }

        $this->tutorAnswer = $answer;
    }

    public function renderLesson(?string $content): string
    {
        // Plain-language labels: beginners should never need a dictionary
        // to understand the lesson structure itself.
        $headings = [
            'START HERE' => 'Start here — read this first',
            'IN SIMPLE WORDS' => 'In simple words',
            'WORDS TO KNOW' => 'Words to know',
            'BEFORE YOU START' => 'Before you start — tick each one',
            'WATCH FIRST — VIDEO SCRIPT AND STORYBOARD' => 'Watch first — video storyboard',
            'OBJECTIVE' => 'By the end, you can…',
            'WHY THIS MATTERS' => 'Why this helps you',
            'LEARN' => 'Learn it slowly',
            'WORKED EXAMPLE' => 'See one done for you',
            'STEP BY STEP' => 'Do it step by step',
            'EXERCISE' => 'Your turn — practise',
            'PROJECT CHECKPOINT' => 'Add this to your project',
            'COMMON MISTAKES' => 'Mistakes everyone makes',
            'RESOURCES' => 'Helpful links',
            'DELIVERABLE' => 'What to show as proof',
            'DO IT NOW — YOUR TASK CHECKLIST' => 'Do it now — tick each task',
            'IF YOU GET STUCK' => 'If you get stuck',
            'YOU DID IT' => 'You did it 🎉',
            'CHECK YOURSELF' => 'Check yourself',
        ];
        $html = '';
        $code = [];

        $flushCode = function () use (&$html, &$code) {
            if ($code !== []) {
                $html .= '<pre class="mt-3 overflow-x-auto rounded-2xl bg-zinc-950 p-4 text-xs leading-6 text-emerald-100">'.e(implode("\n", $code)).'</pre>';
                $code = [];
            }
        };

        foreach (preg_split('/\R/', (string) $content) as $line) {
            if (preg_match('/^\[diagram:(\/images\/lessons\/[a-z0-9-]+\.svg)\|([^\]]+)\]$/', trim($line), $m)) {
                $flushCode();
                $html .= '<figure class="mt-4"><img src="'.e($m[1]).'" alt="'.e($m[2]).'" loading="lazy" class="w-full rounded-3xl border border-zinc-200 dark:border-zinc-800"><figcaption class="mt-2 text-xs text-zinc-500">'.e($m[2]).'</figcaption></figure>';
                continue;
            }
            if (isset($headings[trim($line)])) {
                $flushCode();
                $html .= '<h3 class="lp-lesson-heading">'.e($headings[trim($line)]).'</h3>';
                continue;
            }
            if (preg_match('/^\[ \]\s+(.+)$/', trim($line), $m)) {
                $flushCode();
                $key = 'lp-task-'.md5($m[1]);
                $html .= '<label class="lp-task"><input type="checkbox" data-task-check="'.e($key).'"> <span>'.e($m[1]).'</span></label>';
                continue;
            }
            if (preg_match('/^Scene (\d+) \(([^)]+)\) — Visual: (.+?)\. Say: (.+)$/', trim($line), $m)) {
                $flushCode();
                $html .= '<div class="lp-scene"><span class="lp-scene-time">Scene '.e($m[1]).' · '.e($m[2]).'</span><p><strong>See:</strong> '.e($m[3]).'.</p><p><strong>Hear:</strong> “'.e($m[4]).'”</p></div>';
                continue;
            }
            if (preg_match('/^-\s+(.+)$/', trim($line), $m)) {
                $flushCode();
                $html .= '<p class="lp-glossary">• '.e($m[1]).'</p>';
                continue;
            }
            if (preg_match('/^( {4}|\t)/', $line)) {
                $code[] = preg_replace('/^( {4}|\t)/', '', $line);
                continue;
            }
            $flushCode();
            if (trim($line) !== '') {
                $html .= '<p class="mt-3">'.e($line).'</p>';
            }
        }
        $flushCode();

        return $html;
    }

    public function render()
    {
        $user = auth()->user();
        $enrollment = $user ? $this->course->enrollmentFor($user) : null;
        $modules = $this->course->publishedModules()->get();
        $nextModule = $enrollment
            ? $modules->first(fn ($module) => ! $module->isCompletedBy($enrollment))
            : $modules->first();
        $quiz = $this->course->quizzes()->published()->withCount('questions')->first();
        $quizUnlocked = $enrollment && $modules->isNotEmpty() && $nextModule === null;

        return $this->view([
            'course' => $this->course,
            'user' => $user,
            'enrollment' => $enrollment,
            'modules' => $modules,
            'nextModule' => $nextModule,
            'quiz' => $quiz,
            'quizUnlocked' => $quizUnlocked,
            'certificate' => $enrollment?->certificate(),
            'renderLesson' => fn (?string $content) => $this->renderLesson($content),
            'related' => Course::query()->published()->whereKeyNot($this->course->id)
                ->when($this->course->category_id, fn ($q) => $q->where('category_id', $this->course->category_id))
                ->withCount(['modules as module_count' => fn ($q) => $q->where('is_published', true)])
                ->latest('published_at')->take(3)->get(),
        ])->layout('layouts::public')->title($this->course->title);
    }
};
?>

<div class="lp-academy lp-lesson-focus mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <flux:breadcrumbs class="mb-6">
        <flux:breadcrumbs.item :href="route('courses.index')" wire:navigate>{{ __('Courses') }}</flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="route('courses.show', $course)" wire:navigate>{{ $course->title }}</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_22rem]">
        <div class="min-w-0">
            <header data-reveal class="lp-course-hero px-6 py-10 sm:px-9">
                <div class="flex flex-wrap gap-2">
                    <span class="rounded-full bg-lime-300 px-3 py-1 text-xs font-extrabold text-emerald-950">{{ $course->level->label() }}</span>
                    <span class="lp-chip">{{ $course->skill?->name ?? __('General track') }}</span>
                    <span class="lp-chip"><b>{{ $course->estimated_minutes }}m</b> {{ __('self-paced') }}</span>
                </div>
                <h1 data-hero-title class="mt-5 text-4xl font-extrabold tracking-tight sm:text-5xl">{{ $course->title }}</h1>
                <p class="mt-4 max-w-2xl leading-7 text-emerald-50/85">{{ $course->summary }}</p>
                <div class="mt-6 flex flex-wrap gap-2" aria-label="{{ __('How every lesson works') }}">
                    @foreach ([__('1 · Watch first'), __('2 · Pause'), __('3 · Do the task'), __('4 · Tick it off')] as $howStep)
                        <span class="lp-chip">{{ $howStep }}</span>
                    @endforeach
                </div>
                <p class="mt-5 text-sm text-emerald-100/80">{{ __('Instructor') }}: <strong class="text-white">{{ $course->author?->name ?? __('LivePetal Intern team') }}</strong></p>
            </header>

            @if ($course->description && $course->description !== $course->summary)
                <section data-reveal class="mt-8">
                    <h2 class="text-2xl font-extrabold">{{ __('About this course') }}</h2>
                    <p class="mt-3 leading-7 text-zinc-600 dark:text-zinc-400">{{ $course->description }}</p>
                </section>
            @endif

            <section data-reveal class="mt-10 rounded-3xl border border-emerald-200 bg-emerald-50/70 p-6 dark:border-emerald-900 dark:bg-emerald-950/30">
                <h2 class="text-2xl font-extrabold">{{ __("What you'll learn") }}</h2>
                <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                    @forelse ($modules->take(8) as $module)
                        <li class="flex gap-3 text-sm leading-6"><span class="lp-step-dot shrink-0 {{ $module->isCompletedBy($enrollment) ? 'is-done' : '' }}">{{ $module->isCompletedBy($enrollment) ? '✓' : $loop->iteration }}</span><span>{{ $module->title }}</span></li>
                    @empty
                        <li class="text-sm text-zinc-500">{{ __('Lessons are being prepared.') }}</li>
                    @endforelse
                </ul>
            </section>

            <section id="curriculum" class="mt-10 scroll-mt-28" aria-label="{{ __('Curriculum') }}">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="eyebrow">{{ __('Curriculum') }}</p>
                        <h2 class="mt-2 text-2xl font-extrabold">{{ __(':count lessons · :minutes minutes', ['count' => $modules->count(), 'minutes' => $modules->sum('duration_minutes')]) }}</h2>
                    </div>
                    @if ($enrollment)
                        <p class="text-sm font-bold text-emerald-700 dark:text-emerald-300">{{ __(':percent% complete', ['percent' => $enrollment->progress_percent]) }}</p>
                    @endif
                </div>

                <div class="lp-accordion mt-5 overflow-hidden rounded-3xl border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                    @foreach ($modules as $index => $module)
                        @php($done = $module->isCompletedBy($enrollment))
                        <details @if ($nextModule?->id === $module->id) open @endif>
                            <summary class="flex items-center gap-4 px-5 py-4 hover:bg-emerald-50/60 dark:hover:bg-emerald-950/30">
                                <span class="lp-step-dot shrink-0 {{ $done ? 'is-done' : '' }}">{{ $done ? '✓' : $index + 1 }}</span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate font-bold">{{ $module->title }}</span>
                                    <span class="text-xs text-zinc-500">{{ __('Lesson :n of :total', ['n' => $index + 1, 'total' => $modules->count()]) }} · {{ $module->duration_minutes }} {{ __('minutes') }} @if ($nextModule?->id === $module->id && $enrollment) · <strong class="text-emerald-700 dark:text-emerald-300">{{ __('Up next') }}</strong> @endif</span>
                                </span>
                                <span class="lp-chev" aria-hidden="true">⌄</span>
                            </summary>
                            <div class="lp-acc-body px-5 pb-5 pl-[4.25rem]">
                                @if ($module->hasVideo())
                                    <div class="mb-5 max-w-2xl overflow-hidden rounded-3xl bg-black">
                                        @if ($module->embedUrl())
                                            <iframe src="{{ $module->embedUrl() }}" class="aspect-video w-full" loading="lazy" allowfullscreen title="{{ $module->title }}"></iframe>
                                        @else
                                            <video controls preload="metadata" playsinline class="aspect-video w-full"><source src="{{ $module->external_url }}"></video>
                                        @endif
                                    </div>
                                @endif
                                @if ($module->content)
                                    <div class="lp-lesson-body max-w-2xl text-sm leading-7 text-zinc-600 dark:text-zinc-400">{!! $renderLesson($module->content) !!}</div>
                                @endif

                                <div class="mt-6 max-w-2xl rounded-3xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-900 dark:bg-emerald-950/30">
                                    <p class="font-extrabold">{{ __('AI tutor help') }}</p>
                                    <p class="mt-1 text-xs leading-5 text-zinc-500">{{ __('Ask about this lesson, an example, a bug, or your project. Answers are grounded in this lesson.') }}</p>
                                    @auth
                                        <div class="mt-3 flex flex-wrap gap-2">
                                            <select wire:model="tutorMode" class="rounded-xl border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900" aria-label="{{ __('Help type') }}">
                                                <option value="explain">{{ __('Explain') }}</option>
                                                <option value="example">{{ __('Give an example') }}</option>
                                                <option value="debug">{{ __('Debug my problem') }}</option>
                                                <option value="project">{{ __('Project solution help') }}</option>
                                            </select>
                                        </div>
                                        <textarea wire:model="tutorQuestion" rows="3" maxlength="1000" class="mt-2 w-full rounded-2xl border border-zinc-300 bg-white p-3 text-sm dark:border-zinc-700 dark:bg-zinc-900" placeholder="{{ __('What are you stuck on in this lesson?') }}"></textarea>
                                        @error('tutorQuestion') <p class="mt-1 text-xs font-bold text-red-600">{{ $message }}</p> @enderror
                                        <div class="mt-2">
                                            <flux:button wire:click="askTutor({{ $module->id }})" size="sm" variant="primary">{{ __('Ask AI tutor') }}</flux:button>
                                        </div>
                                        @if ($tutorModuleId === $module->id && $tutorAnswer)
                                            <div class="mt-4 whitespace-pre-line rounded-2xl bg-white p-4 text-sm leading-7 dark:bg-zinc-900">{{ $tutorAnswer }}</div>
                                        @endif
                                        @if ($tutorModuleId === $module->id && $tutorError)
                                            <p class="mt-3 text-sm font-bold text-amber-700 dark:text-amber-300">{{ $tutorError }}</p>
                                        @endif
                                    @else
                                        <p class="mt-2 text-sm"><a class="font-bold text-emerald-700 underline" href="{{ route('login') }}">{{ __('Sign in') }}</a> {{ __('to ask the AI tutor.') }}</p>
                                    @endauth
                                </div>
                                <div class="mt-4">
                                    @if ($done)
                                        <flux:badge variant="success" inset="top bottom">{{ __('Completed') }}</flux:badge>
                                    @elseif ($enrollment)
                                        <flux:button wire:click="completeModule({{ $module->id }})" size="sm" variant="primary">{{ __('Mark lesson complete') }}</flux:button>
                                    @else
                                        <flux:button wire:click="enroll" size="sm">{{ $user ? __('Enrol to track progress') : __('Sign in to enrol free') }}</flux:button>
                                    @endif
                                </div>
                            </div>
                        </details>
                    @endforeach
                </div>
            </section>

            <section data-reveal class="mt-10 rounded-3xl border border-zinc-200 p-6 dark:border-zinc-800">
                <h2 class="text-2xl font-extrabold">{{ __('Certificate path') }}</h2>
                <ol class="mt-6 grid gap-4 sm:grid-cols-3">
                    <li class="flex gap-3"><span class="lp-step-dot {{ $enrollment ? 'is-done' : '' }}">1</span><span class="text-sm"><strong class="block">{{ __('Finish lessons') }}</strong>{{ __('Complete every module.') }}</span></li>
                    <li class="flex gap-3"><span class="lp-step-dot {{ $quizUnlocked ? 'is-done' : '' }}">2</span><span class="text-sm"><strong class="block">{{ __('Pass the quiz') }}</strong>{{ $quiz ? __(':count questions · :percent% pass mark', ['count' => $quiz->questions_count, 'percent' => $quiz->pass_percentage]) : __('Quiz coming soon.') }}</span></li>
                    <li class="flex gap-3"><span class="lp-step-dot {{ $certificate ? 'is-done' : '' }}">3</span><span class="text-sm"><strong class="block">{{ __('Share proof') }}</strong>{{ __('Verifiable certificate + portfolio.') }}</span></li>
                </ol>
                @if ($certificate)
                    <div class="mt-6 flex flex-wrap gap-3">
                        <flux:button variant="primary" :href="route('certificates.download', $certificate->uuid)">{{ __('Download certificate') }}</flux:button>
                        <flux:button :href="route('certificates.verify', $certificate->uuid)">{{ __('Verify :serial', ['serial' => $certificate->serial_number]) }}</flux:button>
                    </div>
                @endif
            </section>

            @if ($related->isNotEmpty())
                <section class="mt-12">
                    <h2 class="text-2xl font-extrabold">{{ __('Keep learning') }}</h2>
                    <div data-reveal-group class="mt-5 grid gap-4 sm:grid-cols-3">
                        @foreach ($related as $item)
                            <a href="{{ route('courses.show', $item) }}" data-tilt class="rounded-3xl border border-zinc-200 bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900">
                                <p class="text-xs font-extrabold uppercase tracking-widest text-emerald-700 dark:text-emerald-300">{{ $item->level->label() }} · {{ $item->estimated_minutes }}m</p>
                                <h3 class="mt-2 font-extrabold">{{ $item->title }}</h3>
                                <p class="mt-2 line-clamp-2 text-sm text-zinc-500">{{ $item->summary }}</p>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <aside class="lg:pt-0">
            <div class="lp-sticky-card lp-cert-shine overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-xl shadow-emerald-950/5 dark:border-zinc-800 dark:bg-zinc-900">
                <div class="lp-course-cover p-6" data-initial="{{ strtoupper(substr($course->title, 0, 1)) }}">
                    <div class="relative z-10 flex items-center gap-4">
                        @if ($enrollment)
                            <div class="lp-ring" style="--p:{{ min($enrollment->progress_percent, 100) }}"><span>{{ $enrollment->progress_percent }}%</span></div>
                        @endif
                        <div class="text-white">
                            <p class="text-3xl font-black">{{ __('Free') }}</p>
                            <p class="text-sm text-emerald-50/85">{{ __('Full access · no card') }}</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    @if ($enrollment?->isComplete())
                        <flux:callout variant="success" icon="check-circle">{{ __('Course completed — certificate ready.') }}</flux:callout>
                    @elseif ($enrollment && $nextModule)
                        <p class="text-xs font-extrabold uppercase tracking-widest text-emerald-700 dark:text-emerald-300">{{ __('Resume') }}</p>
                        <p class="mt-1 font-bold">{{ $nextModule->title }}</p>
                        <div data-progress="{{ $enrollment->progress_percent }}" class="lp-progress mt-4 h-2 rounded-full bg-zinc-100 dark:bg-zinc-800" role="progressbar" aria-valuenow="{{ $enrollment->progress_percent }}" aria-valuemin="0" aria-valuemax="100"><span></span></div>
                    @endif

                    <div class="mt-5 grid gap-3">
                        @if (! $enrollment)
                            <flux:button variant="primary" wire:click="enroll" class="justify-center" data-magnetic>{{ $user ? __('Enrol free now') : __('Sign in to enrol free') }}</flux:button>
                        @elseif ($quiz && $quizUnlocked)
                            <flux:button variant="primary" :href="route('courses.quiz', $course)" wire:navigate class="justify-center" data-magnetic>{{ __('Take the quiz') }}</flux:button>
                        @elseif ($quiz)
                            <flux:button disabled class="justify-center">{{ __('Quiz unlocks after lessons') }}</flux:button>
                        @endif
                        <flux:button :href="route('courses.index')" class="justify-center">{{ __('Browse all courses') }}</flux:button>
                    </div>

                    <ul class="mt-6 space-y-3 text-sm text-zinc-600 dark:text-zinc-400">
                        <li>✓ {{ __(':count lessons', ['count' => $modules->count()]) }} · {{ $course->estimated_minutes }}m</li>
                        <li>✓ {{ $quiz ? __('Quiz · :percent% pass mark', ['percent' => $quiz->pass_percentage]) : __('Quiz coming soon') }}</li>
                        <li>✓ {{ __('Progress saved automatically') }}</li>
                        <li>✓ {{ __('Verifiable certificate path') }}</li>
                        <li>✓ {{ __('Mobile friendly · learn anywhere') }}</li>
                    </ul>

                    <div class="mt-6 rounded-3xl bg-emerald-50 p-4 text-sm dark:bg-emerald-950/40">
                        <strong>{{ __('Built by the founding cohort.') }}</strong>
                        <p class="mt-1 text-zinc-600 dark:text-zinc-400">{{ __('Peace, Goodnews and their LivePetal IT set built this for the students coming after them.') }}</p>
                        <a href="{{ route('founding.index') }}" wire:navigate class="mt-2 inline-block font-bold text-emerald-700 underline-offset-4 hover:underline dark:text-emerald-300">{{ __('See their story →') }}</a>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <div class="lp-mobile-course-cta"><a href="#curriculum">{{ $enrollment ? __('Continue lessons') : __('View curriculum') }}</a></div>
</div>
