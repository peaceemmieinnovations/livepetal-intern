<?php

use App\Models\Course;
use App\Models\QuizAttempt;
use App\Services\EmailAutomation;
use Livewire\Component;

new class extends Component
{
    public Course $course;
    /** @var array<int, int> */
    public array $answers = [];
    public ?int $lastScore = null;
    public ?int $lastTotal = null;
    public bool $lastPassed = false;

    public function mount(Course $course): void
    {
        abort_unless($course->status->value === 'published' && $course->published_at, 404);
        $this->course = $course;
    }

    private function enrollment()
    {
        return auth()->user() ? $this->course->enrollmentFor(auth()->user()) : null;
    }

    private function unlocked(): bool
    {
        $enrollment = $this->enrollment();
        $modules = $this->course->publishedModules()->get();

        return $enrollment !== null && $modules->isNotEmpty()
            && $modules->every(fn ($module) => $module->isCompletedBy($enrollment));
    }

    public function submit(): void
    {
        abort_unless($this->unlocked(), 403);
        $quiz = $this->quiz();
        abort_unless($quiz, 404);
        $questions = $quiz->questions;
        $score = 0;
        foreach ($questions as $question) {
            if ((int) ($this->answers[$question->id] ?? -1) === $question->correct_option) {
                $score++;
            }
        }
        $total = $questions->count();
        $passed = $total > 0 && ($score / $total * 100) >= $quiz->pass_percentage;
        $attempt = QuizAttempt::query()->create([
            'quiz_id' => $quiz->id,
            'user_id' => auth()->id(),
            'answers' => $this->answers,
            'score' => $score,
            'total' => $total,
            'passed' => $passed,
        ]);
        app(EmailAutomation::class)->quizResult($attempt);
        $this->lastScore = $score;
        $this->lastTotal = $total;
        $this->lastPassed = $passed;
    }

    private function quiz()
    {
        return $this->course->quizzes()->published()->with('questions')->first();
    }

    public function render()
    {
        $enrollment = $this->enrollment();

        return $this->view([
            'quiz' => $this->quiz(),
            'enrollment' => $enrollment,
            'unlocked' => $this->unlocked(),
            'certificate' => $enrollment?->certificate(),
            'bestAttempt' => auth()->user() && $this->quiz()
                ? QuizAttempt::query()->where('quiz_id', $this->quiz()->id)->where('user_id', auth()->id())->orderByDesc('score')->first()
                : null,
        ])->layout('layouts::public')->title(__(':course — Quiz', ['course' => $this->course->title]));
    }
};
?>

<div class="mx-auto w-full max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
    <header data-reveal class="lp-course-hero px-6 py-10 sm:px-9">
        <span class="lp-eyebrow-v3">{{ __('Course quiz') }}</span>
        <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-5xl">{{ $course->title }}</h1>
        @if ($quiz)
            <div class="mt-6 flex flex-wrap gap-3">
                <span class="lp-chip"><b>{{ $quiz->questions->count() }}</b> {{ __('questions') }}</span>
                <span class="lp-chip"><b>{{ $quiz->pass_percentage }}%</b> {{ __('pass mark') }}</span>
                @if ($bestAttempt)<span class="lp-chip">{{ __('Best') }} <b>{{ $bestAttempt->score }}/{{ $bestAttempt->total }}</b></span>@endif
            </div>
        @endif
    </header>

    @if (! $quiz || $quiz->questions->isEmpty())
        <flux:callout icon="academic-cap" class="mt-8">{{ __('No published quiz for this course yet.') }}</flux:callout>
    @elseif (! $unlocked)
        <section data-reveal class="mt-8 rounded-3xl border border-amber-200 bg-amber-50 p-6 dark:border-amber-900 dark:bg-amber-950/30">
            <h2 class="text-xl font-extrabold">🔒 {{ __('Quiz locked') }}</h2>
            <p class="mt-2 text-sm leading-6 text-zinc-600 dark:text-zinc-400">
                {{ $enrollment ? __('Finish every lesson first — then this quiz opens and your certificate path continues.') : __('Enrol free and finish the lessons first.') }}
            </p>
            @if ($enrollment)
                <div data-progress="{{ $enrollment->progress_percent }}" class="lp-progress mt-4 h-2 rounded-full bg-amber-100 dark:bg-amber-900" role="progressbar" aria-valuenow="{{ $enrollment->progress_percent }}" aria-valuemin="0" aria-valuemax="100"><span></span></div>
                <p class="mt-2 text-xs font-bold">{{ __(':percent% of lessons complete', ['percent' => $enrollment->progress_percent]) }}</p>
            @endif
            <flux:button variant="primary" class="mt-5" :href="route('courses.show', $course)" wire:navigate>{{ __('Back to lessons') }}</flux:button>
        </section>
    @else
        @if ($quiz->description)<p class="mt-6 leading-7 text-zinc-600 dark:text-zinc-400">{{ $quiz->description }}</p>@endif

        @if ($lastTotal !== null)
            <section data-reveal class="mt-8 rounded-3xl border {{ $lastPassed ? 'border-emerald-300 bg-emerald-50 dark:bg-emerald-950/40' : 'border-amber-300 bg-amber-50 dark:bg-amber-950/30' }} p-6" aria-live="polite">
                <h2 class="text-2xl font-extrabold">{{ $lastPassed ? __('Passed — well done 🎉') : __('Not passed yet') }}</h2>
                <p class="mt-2">{{ __('You scored :score of :total (:percent%).', ['score' => $lastScore, 'total' => $lastTotal, 'percent' => $lastTotal ? round($lastScore / $lastTotal * 100) : 0]) }}</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    @if ($certificate)
                        <flux:button variant="primary" :href="route('certificates.download', $certificate->uuid)">{{ __('Download certificate') }}</flux:button>
                        <flux:button :href="route('certificates.verify', $certificate->uuid)">{{ __('Verify certificate') }}</flux:button>
                    @endif
                    <flux:button :href="route('courses.show', $course)" wire:navigate>{{ __('Back to course') }}</flux:button>
                    <flux:button :href="route('courses.index')" wire:navigate>{{ __('More courses') }}</flux:button>
                </div>
            </section>
        @endif

        <form wire:submit="submit" data-quiz-form data-quiz-total="{{ $quiz->questions->count() }}" class="mt-8">
            <div class="sticky top-20 z-10 rounded-3xl border border-zinc-200 bg-white/90 p-4 backdrop-blur dark:border-zinc-800 dark:bg-zinc-900/90">
                <div class="flex items-center justify-between text-sm font-bold">
                    <span data-quiz-label>{{ __('0 of :total answered', ['total' => $quiz->questions->count()]) }}</span>
                    <span>{{ __('Pass') }} {{ $quiz->pass_percentage }}%</span>
                </div>
                <div class="mt-3 h-2 overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800"><div data-quiz-bar class="h-full w-0 rounded-full bg-gradient-to-r from-emerald-500 to-lime-400 transition-all duration-500"></div></div>
            </div>

            <div class="mt-6 space-y-5">
                @foreach ($quiz->questions as $index => $question)
                    <fieldset data-reveal class="premium-card p-6">
                        <legend class="float-left mb-4 flex items-start gap-3 font-extrabold">
                            <span class="lp-step-dot shrink-0">{{ $index + 1 }}</span><span>{{ $question->question }}</span>
                        </legend>
                        <div class="clear-both grid gap-2 sm:grid-cols-2">
                            @foreach ($question->options as $optionIndex => $option)
                                <label class="lp-quiz-option flex cursor-pointer items-center gap-3 rounded-2xl border border-zinc-200 px-4 py-3 text-sm transition hover:-translate-y-0.5 hover:border-emerald-300 dark:border-zinc-800">
                                    <input type="radio" name="q{{ $question->id }}" wire:model="answers.{{ $question->id }}" value="{{ $optionIndex }}" class="accent-emerald-600">
                                    <span>{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
            </div>
            <flux:button type="submit" variant="primary" class="mt-7 w-full justify-center sm:w-auto" data-magnetic>{{ __('Submit quiz') }}</flux:button>
        </form>
    @endif
</div>
