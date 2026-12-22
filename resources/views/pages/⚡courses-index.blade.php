<?php

use App\Enums\CourseLevel;
use App\Models\Course;
use App\Models\Skill;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $search = '';
    public string $level = '';
    public string $track = '';
    public string $duration = '';
    public string $sort = 'popular';

    public function updated($property): void
    {
        if (in_array($property, ['search', 'level', 'track', 'duration', 'sort'], true)) {
            $this->resetPage();
        }
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'level', 'track', 'duration']);
        $this->sort = 'popular';
        $this->resetPage();
    }

    public function render()
    {
        $user = auth()->user();

        $courses = Course::query()
            ->published()
            ->with(['skill', 'author'])
            ->withCount(['modules as module_count' => fn ($q) => $q->where('is_published', true), 'enrollments', 'quizzes'])
            ->when(filled($this->level), fn ($q) => $q->where('level', $this->level))
            ->when(filled($this->track), fn ($q) => $q->where('category_id', $this->track))
            ->when($this->duration === 'short', fn ($q) => $q->where('estimated_minutes', '<=', 60))
            ->when($this->duration === 'medium', fn ($q) => $q->whereBetween('estimated_minutes', [61, 180]))
            ->when($this->duration === 'long', fn ($q) => $q->where('estimated_minutes', '>', 180))
            ->when(filled($this->search), fn ($q) => $q->where(fn ($q) => $q
                ->where('title', 'like', '%'.$this->search.'%')
                ->orWhere('summary', 'like', '%'.$this->search.'%')
                ->orWhereHas('skill', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'))))
            ->when($this->sort === 'shortest', fn ($q) => $q->orderBy('estimated_minutes'))
            ->when($this->sort === 'newest', fn ($q) => $q->orderByDesc('published_at'))
            ->when($this->sort === 'popular', fn ($q) => $q->orderByDesc('enrollments_count'))
            ->paginate(9);

        $enrollments = $user
            ? $user->courseEnrollments()->whereIn('course_id', collect($courses->items())->pluck('id'))->get()->keyBy('course_id')
            : collect();

        $resume = $user
            ? $user->courseEnrollments()->with('course')->where('progress_percent', '>', 0)->where('progress_percent', '<', 100)
                ->latest('last_accessed_at')->first()
            : null;

        return $this->view([
            'courses' => $courses,
            'enrollments' => $enrollments,
            'resume' => $resume,
            'user' => $user,
            'levels' => CourseLevel::cases(),
            'tracks' => Skill::query()->whereIn('id', Course::query()->published()->select('category_id'))->orderBy('name')->get(),
            'totalCourses' => Course::query()->published()->count(),
        ])->layout('layouts::public')->title(__('Courses'));
    }
};
?>

<div class="lp-academy mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <header data-reveal class="lp-course-hero px-6 py-12 sm:px-10">
        <span class="lp-eyebrow-v3">{{ __('LivePetal Academy') }}</span>
        <h1 data-hero-title class="mt-5 max-w-3xl text-4xl font-extrabold tracking-tight sm:text-6xl">{{ __('Learn it. Build it. Prove it.') }}</h1>
        <p class="mt-4 max-w-2xl text-base leading-7 text-emerald-50/85">{{ __('Free, self-paced courses built around real intern skills — lessons, quizzes, projects and a verifiable certificate path. No card, no prerequisite.') }}</p>
        <div class="mt-7 flex flex-wrap gap-3">
            <span class="lp-chip"><b>{{ $totalCourses }}</b> {{ __('courses') }}</span>
            <span class="lp-chip">{{ __('Lessons + quizzes') }}</span>
            <span class="lp-chip">{{ __('Certificate path') }}</span>
            <span class="lp-chip">{{ __('Founding cohort proof') }}</span>
        </div>
    </header>

    <section class="mt-8 overflow-hidden rounded-3xl border border-emerald-200 bg-black dark:border-emerald-900" aria-label="{{ __('Course intro video') }}">
        <video controls preload="metadata" playsinline poster="/images/lessons/tech-from-zero.svg" class="aspect-video w-full" onerror="this.closest('section').style.display='none'">
            <source src="/videos/beginner-intro.mp4" type="video/mp4">
        </video>
        <p class="bg-emerald-950 px-5 py-3 text-sm font-bold text-emerald-50">{{ __('Watch: start here — tech from zero (intro)') }}</p>
    </section>

    <section data-reveal class="mt-8 rounded-3xl border-2 border-lime-300 bg-lime-50 p-6 dark:border-lime-800 dark:bg-lime-950/30" aria-label="{{ __('New to tech') }}">
        <p class="eyebrow">{{ __('New to tech?') }}</p>
        <h2 class="mt-2 text-2xl font-extrabold">{{ __('Start here: tech from zero') }}</h2>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-zinc-600 dark:text-zinc-400">{{ __('Never learned tech before? This gentle first course uses plain words, tiny tasks and checklists. Watch, pause, do it, tick it off — no experience needed.') }}</p>
        <div class="mt-4 flex flex-wrap gap-3">
            <a href="{{ route('courses.show', 'start-here-tech-from-zero') }}" class="rounded-full bg-emerald-700 px-5 py-2.5 text-sm font-extrabold text-white hover:bg-emerald-800">{{ __('Start from zero →') }}</a>
            <span class="self-center text-sm font-bold text-emerald-800 dark:text-emerald-300">{{ __('8 tiny lessons · free · phone friendly') }}</span>
        </div>
    </section>

    <section data-reveal class="mt-8" aria-label="{{ __('Beginner to pro learning path') }}">
        <p class="eyebrow">{{ __('Beginner to pro') }}</p>
        <h2 class="mt-2 text-2xl font-extrabold">{{ __('One clear path. Real proof at every step.') }}</h2>
        <div class="lp-path-rail">
            @foreach ([[__('Start'), __('Pick a track and learn the foundations in plain language.')], [__('Practice'), __('Worked examples, exercises and diagrams in every lesson.')], [__('Build'), __('Capstone projects you can show in your portfolio.')], [__('Prove'), __('Pass the quiz and earn a verifiable certificate.')]] as $i => $step)
                <article class="lp-path-step"><b>{{ $i + 1 }}</b><h3 class="mt-3 font-extrabold">{{ $step[0] }}</h3><p class="mt-1 text-sm leading-6 text-zinc-600 dark:text-zinc-400">{{ $step[1] }}</p></article>
            @endforeach
        </div>
    </section>

    @if ($resume?->course)
        <section data-reveal class="mt-6 flex flex-col gap-4 rounded-3xl border border-emerald-200 bg-emerald-50 p-5 dark:border-emerald-900 dark:bg-emerald-950/40 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-emerald-700 dark:text-emerald-300">{{ __('Continue learning') }}</p>
                <h2 class="mt-1 font-bold">{{ $resume->course->title }} · {{ $resume->progress_percent }}%</h2>
                <div data-progress="{{ $resume->progress_percent }}" class="lp-progress mt-3 h-2 w-64 max-w-full rounded-full bg-emerald-100 dark:bg-emerald-900" role="progressbar" aria-valuenow="{{ $resume->progress_percent }}" aria-valuemin="0" aria-valuemax="100"><span></span></div>
            </div>
            <flux:button variant="primary" :href="route('courses.show', $resume->course)" data-magnetic>{{ __('Resume course') }}</flux:button>
        </section>
    @endif

    <section class="lp-filter-bar mt-8 rounded-3xl border border-zinc-200 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900 sm:p-5" aria-label="{{ __('Course filters') }}">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="{{ __('Search title, skill or track…') }}" class="lg:max-w-sm" />
            <div class="flex flex-wrap gap-2" role="group" aria-label="{{ __('Level') }}">
                <button type="button" wire:click="$set('level','')" class="lp-filter-chip {{ $level === '' ? 'is-active' : '' }}">{{ __('All levels') }}</button>
                @foreach ($levels as $courseLevel)
                    <button type="button" wire:click="$set('level','{{ $courseLevel->value }}')" class="lp-filter-chip {{ $level === $courseLevel->value ? 'is-active' : '' }}">{{ $courseLevel->label() }}</button>
                @endforeach
            </div>
            <select wire:model.live="duration" class="rounded-full border border-zinc-300 bg-transparent px-4 py-2 text-sm font-semibold dark:border-zinc-700" aria-label="{{ __('Duration') }}">
                <option value="">{{ __('Any duration') }}</option>
                <option value="short">{{ __('Under 1 hour') }}</option>
                <option value="medium">{{ __('1–3 hours') }}</option>
                <option value="long">{{ __('3+ hours') }}</option>
            </select>
            <select wire:model.live="sort" class="rounded-full border border-zinc-300 bg-transparent px-4 py-2 text-sm font-semibold dark:border-zinc-700" aria-label="{{ __('Sort') }}">
                <option value="popular">{{ __('Most popular') }}</option>
                <option value="newest">{{ __('Newest') }}</option>
                <option value="shortest">{{ __('Shortest first') }}</option>
            </select>
        </div>
        @if ($tracks->isNotEmpty())
            <div class="mt-4 flex flex-wrap gap-2" role="group" aria-label="{{ __('Track') }}">
                <button type="button" wire:click="$set('track','')" class="lp-filter-chip {{ $track === '' ? 'is-active' : '' }}">{{ __('All tracks') }}</button>
                @foreach ($tracks as $skill)
                    <button type="button" wire:click="$set('track','{{ $skill->id }}')" class="lp-filter-chip {{ (string) $track === (string) $skill->id ? 'is-active' : '' }}">{{ $skill->name }}</button>
                @endforeach
            </div>
        @endif
    </section>

    <p class="mt-6 text-sm text-zinc-500" aria-live="polite">{{ __(':count course(s) found', ['count' => $courses->total()]) }}</p>

    @if ($courses->isEmpty())
        <div class="mt-6 rounded-3xl border border-dashed border-zinc-300 p-10 text-center dark:border-zinc-700">
            <h2 class="font-bold">{{ __('No courses match') }}</h2>
            <p class="mt-2 text-sm text-zinc-500">{{ __('Try another keyword, track or duration.') }}</p>
            <flux:button class="mt-5" wire:click="clearFilters">{{ __('Clear all filters') }}</flux:button>
        </div>
    @else
        <div data-reveal-group class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($courses as $course)
                @php($enrollment = $enrollments->get($course->id))
                <article data-course-card class="lp-course-card relative flex flex-col overflow-hidden rounded-3xl border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="lp-course-cover p-5" data-initial="{{ strtoupper(substr($course->title, 0, 1)) }}">
                        <div class="relative z-10 flex flex-wrap gap-2">
                            <span class="rounded-full bg-white/90 px-3 py-1 text-xs font-extrabold text-emerald-900">{{ $course->level->label() }}</span>
                            <span class="rounded-full bg-black/25 px-3 py-1 text-xs font-bold text-white">{{ $course->skill?->name ?? __('General') }}</span>
                        </div>
                        <p class="relative z-10 mt-10 text-xs font-extrabold uppercase tracking-[0.2em] text-lime-200">{{ __('Free course') }}</p>
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h2 class="text-lg font-extrabold leading-snug"><a href="{{ route('courses.show', $course) }}" class="hover:text-brand-600">{{ $course->title }}</a></h2>
                        <p class="mt-2 line-clamp-3 flex-1 text-sm leading-6 text-zinc-600 dark:text-zinc-400">{{ $course->summary }}</p>
                        <dl class="mt-5 grid grid-cols-3 gap-2 text-center text-xs">
                            <div class="rounded-2xl bg-zinc-50 p-2 dark:bg-zinc-800"><dt class="text-zinc-500">{{ __('Lessons') }}</dt><dd class="font-extrabold">{{ $course->module_count ?? 0 }}</dd></div>
                            <div class="rounded-2xl bg-zinc-50 p-2 dark:bg-zinc-800"><dt class="text-zinc-500">{{ __('Time') }}</dt><dd class="font-extrabold">{{ $course->estimated_minutes }}m</dd></div>
                            <div class="rounded-2xl bg-zinc-50 p-2 dark:bg-zinc-800"><dt class="text-zinc-500">{{ __('Quizzes') }}</dt><dd class="font-extrabold">{{ $course->quizzes_count ?? 0 }}</dd></div>
                        </dl>
                        @if ($enrollment)
                            <div data-progress="{{ $enrollment->progress_percent }}" class="lp-progress mt-5 h-2 rounded-full bg-zinc-100 dark:bg-zinc-800" role="progressbar" aria-valuenow="{{ $enrollment->progress_percent }}" aria-valuemin="0" aria-valuemax="100"><span></span></div>
                            <p class="mt-2 text-xs font-bold text-emerald-700 dark:text-emerald-300">{{ __(':percent% complete', ['percent' => $enrollment->progress_percent]) }}</p>
                        @endif
                        <flux:button :href="route('courses.show', $course)" :variant="$enrollment ? 'ghost' : 'primary'" class="mt-5 justify-center" data-magnetic>
                            {{ $enrollment ? __('Continue learning') : __('Open course') }}
                        </flux:button>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-10">{{ $courses->links() }}</div>
    @endif

    <section data-reveal class="lp-course-hero mt-14 px-6 py-10 sm:px-10">
        <h2 class="text-2xl font-extrabold sm:text-3xl">{{ __('From lesson to proof') }}</h2>
        <div class="mt-6 grid gap-4 sm:grid-cols-4">
            @foreach ([__('Learn'), __('Quiz'), __('Build a project'), __('Earn certificate')] as $i => $step)
                <div class="rounded-3xl border border-white/15 bg-white/10 p-5 backdrop-blur">
                    <span class="lp-step-dot">{{ $i + 1 }}</span>
                    <p class="mt-3 font-bold">{{ $step }}</p>
                </div>
            @endforeach
        </div>
        <a href="{{ route('founding.index') }}" wire:navigate class="mt-6 inline-block font-bold text-lime-300 underline-offset-4 hover:underline">{{ __('Meet the founding cohort behind LivePetal Intern →') }}</a>
    </section>
</div>
