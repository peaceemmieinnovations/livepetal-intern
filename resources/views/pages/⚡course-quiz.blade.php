<?php

use App\Models\Course;
use App\Models\QuizAttempt;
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

    public function submit(): void
    {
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

        QuizAttempt::query()->create([
            'quiz_id' => $quiz->id,
            'user_id' => auth()->id(),
            'answers' => $this->answers,
            'score' => $score,
            'total' => $total,
            'passed' => $passed,
        ]);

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
        return $this->view(['quiz' => $this->quiz()])
            ->layout('layouts::public')
            ->title(__(':course — Quiz', ['course' => $this->course->title]));
    }
};
?>

<div class="mx-auto w-full max-w-3xl px-4 py-14 sm:px-6 lg:px-8">
    <p class="eyebrow">{{ $course->title }}</p>
    <h1 class="mt-4 text-3xl font-semibold tracking-tight">{{ __('Course quiz') }}</h1>

    @if (! $quiz || $quiz->questions->isEmpty())
        <flux:callout icon="academic-cap" class="mt-8">{{ __('No published quiz for this course yet.') }}</flux:callout>
    @else
        <p class="mt-3 text-zinc-500 dark:text-zinc-400">{{ $quiz->description }}</p>
        <p class="mt-1 text-sm text-zinc-500">{{ __('Pass mark: :percent%', ['percent' => $quiz->pass_percentage]) }}</p>

        @if ($lastTotal !== null)
            <flux:callout :icon="$lastPassed ? 'check-circle' : 'x-circle'" class="mt-8">
                {{ __('You scored :score of :total.', ['score' => $lastScore, 'total' => $lastTotal]) }}
                {{ $lastPassed ? __('Passed — well done.') : __('Not passed yet. Review the course and try again.') }}
            </flux:callout>
        @endif

        <form wire:submit="submit" class="mt-8 space-y-5">
            @foreach ($quiz->questions as $index => $question)
                <fieldset class="premium-card p-6">
                    <legend class="font-semibold">{{ $index + 1 }}. {{ $question->question }}</legend>
                    <div class="mt-4 space-y-2">
                        @foreach ($question->options as $optionIndex => $option)
                            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-zinc-200 px-4 py-3 text-sm hover:border-brand-300 dark:border-zinc-800">
                                <input type="radio" wire:model="answers.{{ $question->id }}" value="{{ $optionIndex }}" class="accent-emerald-600">
                                <span>{{ $option }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach

            <flux:button type="submit" variant="primary">{{ __('Submit quiz') }}</flux:button>
        </form>
    @endif
</div>
