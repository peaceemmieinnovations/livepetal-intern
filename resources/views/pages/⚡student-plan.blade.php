<?php

use App\Models\LearningPlan;
use Livewire\Component;

new class extends Component
{
    public string $track = '';

    public function mount(): void
    {
        $this->ensurePlan();
    }

    public function toggleMilestone(int $milestoneId): void
    {
        $plan = $this->plan();
        $milestone = $plan?->milestones()->findOrFail($milestoneId);
        abort_unless($milestone, 404);

        $milestone->update([
            'completed_at' => $milestone->completed_at ? null : now(),
        ]);
    }

    public function saveTrack(): void
    {
        $validated = $this->validate(['track' => ['nullable', 'string', 'max:120']]);
        $this->plan()?->update(['track' => $validated['track'] ?: null]);
        $this->dispatch('toast-show', heading: __('Plan updated'), variant: 'success');
    }

    private function profile()
    {
        $profile = auth()->user()?->studentProfile;
        abort_unless($profile, 404);

        return $profile;
    }

    private function plan(): ?LearningPlan
    {
        return $this->profile()->learningPlans()->with('milestones')->latest()->first();
    }

    private function ensurePlan(): void
    {
        $profile = $this->profile();

        if ($profile->learningPlans()->exists()) {
            $this->track = (string) $this->plan()?->track;

            return;
        }

        $placement = $profile->placement;
        $startsOn = $placement?->starts_on ?? today();
        $endsOn = $placement?->ends_on ?? $startsOn->copy()->addMonths(6)->subDay();

        $plan = $profile->learningPlans()->create([
            'placement_id' => $placement?->id,
            'title' => __('My six-month skill plan'),
            'starts_on' => $startsOn,
            'ends_on' => $endsOn,
            'status' => 'active',
        ]);

        $months = [
            ['Foundations', 'Tools, workflow and your first small ship.'],
            ['Core skills', 'Courses and quizzes on your chosen track.'],
            ['Build', 'A real project with supervisor feedback.'],
            ['Deepen', 'Harder problems, teaching and portfolio polish.'],
            ['Showcase', 'Present progress and verify projects and skills.'],
            ['Prove it', 'Compile your IT report and presentation slides.'],
        ];

        foreach ($months as $index => [$title, $focus]) {
            $plan->milestones()->create([
                'month_number' => $index + 1,
                'title' => $title,
                'focus' => $focus,
                'due_on' => $startsOn->copy()->addMonths($index + 1)->subDay(),
            ]);
        }
    }

    public function render()
    {
        return $this->view(['plan' => $this->plan()])
            ->layout('layouts::app')
            ->title(__('Six-month plan'));
    }
};
?>

<div class="flex w-full flex-1 flex-col gap-6">
    <header>
        <flux:heading size="2xl">{{ __('My six-month skill plan') }}</flux:heading>
        <flux:text class="mt-1 block">{{ __('Plan the whole placement around the skill you are learning, month by month.') }}</flux:text>
    </header>

    @if ($plan)
        <section class="premium-card p-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm text-zinc-500">{{ $plan->starts_on->format('d M Y') }} — {{ $plan->ends_on->format('d M Y') }}</p>
                    <p class="mt-2 text-3xl font-semibold">{{ $plan->progressPercentage() }}%</p>
                    <p class="text-sm text-zinc-500">{{ __('milestones complete') }}</p>
                </div>
                <form wire:submit="saveTrack" class="flex items-end gap-2">
                    <flux:field>
                        <flux:label>{{ __('Skill track') }}</flux:label>
                        <flux:input wire:model="track" placeholder="e.g. Web development" />
                    </flux:field>
                    <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
                </form>
            </div>
            <div class="mt-5 h-2 overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-800">
                <div class="h-full bg-brand-500 transition-all" style="width: {{ $plan->progressPercentage() }}%"></div>
            </div>
        </section>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($plan->milestones as $milestone)
                <article class="premium-card p-6">
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-600 dark:text-brand-400">{{ __('Month :number', ['number' => $milestone->month_number]) }}</p>
                    <h3 class="mt-3 font-semibold">{{ $milestone->title }}</h3>
                    <p class="mt-2 text-sm leading-6 text-zinc-600 dark:text-zinc-400">{{ $milestone->focus }}</p>
                    <p class="mt-3 text-xs text-zinc-500">{{ __('Due :date', ['date' => $milestone->due_on?->format('d M Y')]) }}</p>
                    <flux:button wire:click="toggleMilestone({{ $milestone->id }})" size="sm" :variant="$milestone->isComplete() ? 'ghost' : 'primary'" class="mt-5">
                        {{ $milestone->isComplete() ? __('Completed ✓ — undo') : __('Mark complete') }}
                    </flux:button>
                </article>
            @endforeach
        </div>

        <section class="premium-card p-6">
            <flux:heading size="lg">{{ __('Presentation slides') }}</flux:heading>
            <flux:text class="mt-2 block">{{ __('Download a slide deck compiled from your activity records and projects for your school presentation.') }}</flux:text>
            <div class="mt-4 flex flex-wrap gap-3">
                <flux:button :href="route('student.reports.download', 'pdf')" variant="primary">{{ __('Report PDF') }}</flux:button>
                <flux:button :href="route('student.reports.download', 'docx')" variant="ghost" class="border border-zinc-200 dark:border-zinc-800">{{ __('Report DOCX') }}</flux:button>
                <flux:button :href="route('student.reports.download', 'pptx')" variant="ghost" class="border border-zinc-200 dark:border-zinc-800">{{ __('Slides PPTX') }}</flux:button>
                <flux:button :href="route('student.slides.download')" variant="ghost" class="border border-zinc-200 dark:border-zinc-800">{{ __('Slides HTML') }}</flux:button>
            </div>
        </section>
    @endif
</div>
