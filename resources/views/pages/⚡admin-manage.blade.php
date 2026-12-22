<?php

use App\Actions\ChangeUserRole;
use App\Enums\UserRole;
use App\Models\BlogPost;
use App\Models\Cohort;
use App\Models\CommunityPost;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Quiz;
use App\Models\StudentExperience;
use App\Models\User;
use Livewire\Component;

new class extends Component
{
    public string $cohortName = '';

    public string $quizTitle = '';

    public ?int $quizCourseId = null;

    /** @var array<int, string> */
    public array $roleSelections = [];

    /** @var array<int, string> */
    public array $videoUrls = [];

    public function changeRole(int $userId): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        $target = User::query()->findOrFail($userId);
        $role = UserRole::tryFrom($this->roleSelections[$userId] ?? '') ?? $target->role;
        app(ChangeUserRole::class)->execute(auth()->user(), $target, $role);

        $this->dispatch('toast-show', heading: __('Role updated'), variant: 'success');
    }

    public function createCohort(): void
    {
        $this->authorize('approve-members');
        $validated = $this->validate(['cohortName' => ['required', 'string', 'max:120']]);

        $slug = str($validated['cohortName'])->slug()->value();
        Cohort::query()->firstOrCreate(
            ['slug' => $slug],
            [
            'name' => $validated['cohortName'],
            'academic_year' => now()->format('Y'),
            'starts_on' => today(),
            'ends_on' => today()->addMonths(6)->subDay(),
            'status' => Cohort::STATUS_PLANNED,
            'created_by' => auth()->id(),
            ],
        );

        $this->cohortName = '';
        $this->dispatch('toast-show', heading: __('Cohort created'), variant: 'success');
    }

    public function createQuiz(): void
    {
        $this->authorize('approve-members');
        $validated = $this->validate([
            'quizTitle' => ['required', 'string', 'max:160'],
            'quizCourseId' => ['required', 'exists:courses,id'],
        ]);

        Quiz::query()->create([
            'course_id' => $validated['quizCourseId'],
            'title' => $validated['quizTitle'],
            'is_published' => false,
        ]);

        $this->quizTitle = '';
        $this->dispatch('toast-show', heading: __('Draft quiz created'), text: __('Add questions, then publish it.'), variant: 'success');
    }

    public function toggleQuiz(int $quizId): void
    {
        $this->authorize('approve-members');
        $quiz = Quiz::query()->withCount('questions')->findOrFail($quizId);
        if (! $quiz->is_published && $quiz->questions_count === 0) {
            $this->dispatch('toast-show', heading: __('Add questions first'), text: __('A quiz with no questions cannot be published.'), variant: 'danger');
            return;
        }
        $quiz->update(['is_published' => ! $quiz->is_published]);
    }

    public function reviewStory(int $id, string $status): void
    {
        $this->authorize('approve-members');
        abort_unless(in_array($status, ['published', 'rejected'], true), 422);
        StudentExperience::query()->findOrFail($id)->update(['status' => $status, 'reviewed_by' => auth()->id(), 'reviewed_at' => now(), 'published_at' => $status === 'published' ? now() : null]);
    }

    public function toggleCourse(int $courseId): void
    {
        $this->authorize('approve-members');
        $course = Course::query()->findOrFail($courseId);
        $publishing = $course->status->value !== 'published';
        $course->update([
            'status' => $publishing ? 'published' : 'draft',
            'published_at' => $publishing ? ($course->published_at ?? now()) : null,
        ]);
        $this->dispatch('toast-show', heading: $publishing ? __('Course published') : __('Course unpublished'), variant: 'success');
    }

    public function saveVideo(int $moduleId): void
    {
        $this->authorize('approve-members');
        $validated = $this->validate(['videoUrls.'.$moduleId => ['nullable', 'string', 'max:500']]);
        $url = trim((string) ($validated['videoUrls'][$moduleId] ?? ''));
        CourseModule::query()->findOrFail($moduleId)->update([
            'external_url' => $url !== '' ? $url : null,
            'content_type' => $url !== '' ? 'video' : 'text',
        ]);
        $this->dispatch('toast-show', heading: __('Lesson video saved'), variant: 'success');
    }

    public function render()
    {
        return $this->view([
            'users' => User::query()->latest()->limit(20)->get(),
            'cohorts' => Cohort::query()->withCount('students')->latest()->get()->unique(fn ($cohort) => str($cohort->name)->lower()->squish()->value())->values(),
            'courses' => Course::query()->with(['modules' => fn ($q) => $q->orderBy('sort_order')])->latest()->limit(20)->get(),
            'posts' => BlogPost::query()->latest()->limit(10)->get(),
            'community' => CommunityPost::query()->latest()->limit(10)->get(),
            'quizzes' => Quiz::query()->with('course')->withCount('questions')->latest()->get(),
            'stories' => StudentExperience::query()->with('studentProfile.user')->latest()->limit(20)->get(),
        ])->layout('layouts::app')->title(__('Manage platform'));
    }
};
?>

<div class="flex w-full flex-1 flex-col gap-8">
    <header>
        <flux:heading size="2xl">{{ __('Manage platform') }}</flux:heading>
        <flux:text class="mt-1 block">{{ __('Users, cohorts, courses, quizzes, blog and community in one place.') }}</flux:text>
    </header>

    <section class="grid gap-4 lg:grid-cols-2">
        <form wire:submit="createCohort" class="premium-card space-y-4 p-6">
            <flux:heading size="lg">{{ __('New cohort') }}</flux:heading>
            <flux:field>
                <flux:label>{{ __('Cohort name') }}</flux:label>
                <flux:input wire:model="cohortName" placeholder="LivePetal IT Cohort 2027" />
                <flux:error name="cohortName" />
            </flux:field>
            <flux:button type="submit" variant="primary">{{ __('Create cohort') }}</flux:button>
        </form>

        <form wire:submit="createQuiz" class="premium-card space-y-4 p-6">
            <flux:heading size="lg">{{ __('New course quiz') }}</flux:heading>
            <flux:field>
                <flux:label>{{ __('Course') }}</flux:label>
                <flux:select wire:model="quizCourseId">
                    <flux:select.option value="">{{ __('Choose a course') }}</flux:select.option>
                    @foreach ($courses as $course)
                        <flux:select.option value="{{ $course->id }}">{{ $course->title }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="quizCourseId" />
            </flux:field>
            <flux:field>
                <flux:label>{{ __('Quiz title') }}</flux:label>
                <flux:input wire:model="quizTitle" />
                <flux:error name="quizTitle" />
            </flux:field>
            <flux:button type="submit" variant="primary">{{ __('Create draft quiz') }}</flux:button>
        </form>
    </section>

    <section class="premium-card p-6">
        <flux:heading size="lg">{{ __('Cohorts') }}</flux:heading>
        <ul class="mt-4 divide-y divide-zinc-100 dark:divide-zinc-800">
            @forelse ($cohorts as $cohort)
                <li class="flex justify-between py-3 text-sm"><span>{{ $cohort->name }}</span><span class="text-zinc-500">{{ $cohort->students_count }} {{ __('students') }} · {{ $cohort->status }}</span></li>
            @empty
                <li class="py-3 text-sm text-zinc-500">{{ __('No cohorts yet.') }}</li>
            @endforelse
        </ul>
    </section>

    <section class="premium-card p-6">
        <flux:heading size="lg">{{ __('Quizzes') }}</flux:heading>
        <ul class="mt-4 divide-y divide-zinc-100 dark:divide-zinc-800">
            @forelse ($quizzes as $quiz)
                <li class="flex items-center justify-between gap-4 py-3 text-sm">
                    <span>{{ $quiz->title }} <span class="text-zinc-500">· {{ $quiz->course?->title }} · {{ $quiz->questions_count }} {{ __('questions') }}</span></span>
                    <flux:button wire:click="toggleQuiz({{ $quiz->id }})" size="sm" variant="ghost">{{ $quiz->is_published ? __('Unpublish') : __('Publish') }}</flux:button>
                </li>
            @empty
                <li class="py-3 text-sm text-zinc-500">{{ __('No quizzes yet.') }}</li>
            @endforelse
        </ul>
    </section>

    <section class="premium-card p-6"><flux:heading size="lg">{{ __('Student experience review') }}</flux:heading><ul class="mt-4 divide-y">@forelse ($stories as $story)<li class="flex flex-wrap items-center justify-between gap-3 py-3 text-sm"><span>{{ $story->title }} · {{ $story->studentProfile?->user?->name }} · {{ $story->status }}</span><span class="flex gap-2"><flux:button wire:click="reviewStory({{ $story->id }}, 'published')" size="sm" variant="primary">Publish</flux:button><flux:button wire:click="reviewStory({{ $story->id }}, 'rejected')" size="sm" variant="ghost">Reject</flux:button></span></li>@empty<li class="py-3 text-sm">No submissions yet.</li>@endforelse</ul></section>
    <section class="grid gap-4 lg:grid-cols-3">
        <div class="premium-card p-6">
            <flux:heading size="lg">{{ __('Recent users') }}</flux:heading>
            <ul class="mt-4 space-y-2 text-sm">
                @foreach ($users as $user)
                    <li class="space-y-2">
                        <div class="flex justify-between gap-3"><span class="truncate">{{ $user->name }}</span><span class="text-zinc-500">{{ $user->role->label() }}</span></div>
                        @if (auth()->user()?->isSuperAdmin())
                            <div class="flex gap-2">
                                <flux:select wire:model="roleSelections.{{ $user->id }}" size="sm">
                                    @foreach (\App\Enums\UserRole::cases() as $role)
                                        <flux:select.option value="{{ $role->value }}" :selected="$user->role === $role">{{ $role->label() }}</flux:select.option>
                                    @endforeach
                                </flux:select>
                                <flux:button wire:click="changeRole({{ $user->id }})" size="sm" variant="ghost">{{ __('Set role') }}</flux:button>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="premium-card p-6">
            <flux:heading size="lg">{{ __('Courses') }}</flux:heading>
            <ul class="mt-4 space-y-2 text-sm">
                @foreach ($courses as $course)
                    <li class="space-y-2 border-b border-zinc-100 pb-3 dark:border-zinc-800">
                        <div class="flex items-center justify-between gap-3">
                            <a href="{{ route('courses.show', $course) }}" class="truncate font-semibold text-emerald-700 underline-offset-4 hover:underline dark:text-emerald-300">{{ $course->title }}</a>
                            <span class="shrink-0 text-zinc-500">{{ $course->status->value }}{{ $course->published_at ? '' : ' · no date' }}</span>
                        </div>
                        <flux:button wire:click="toggleCourse({{ $course->id }})" size="sm" variant="ghost">{{ $course->status->value === 'published' ? __('Unpublish') : __('Publish') }}</flux:button>
                        <details>
                            <summary class="cursor-pointer text-xs font-bold">{{ __('Lesson videos') }} ({{ $course->modules->whereNotNull('external_url')->count() }}/{{ $course->modules->count() }})</summary>
                            <div class="mt-2 space-y-2">
                                @foreach ($course->modules as $module)
                                    <div class="flex gap-2">
                                        <flux:input wire:model="videoUrls.{{ $module->id }}" size="sm" placeholder="{{ $module->external_url ?: __('YouTube/Vimeo/MP4 URL for: ').$module->title }}" aria-label="{{ __('Video URL') }} {{ $module->title }}" />
                                        <flux:button wire:click="saveVideo({{ $module->id }})" size="sm" variant="ghost">{{ __('Save') }}</flux:button>
                                    </div>
                                @endforeach
                            </div>
                        </details>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="premium-card p-6">
            <flux:heading size="lg">{{ __('Blog & community') }}</flux:heading>
            <ul class="mt-4 space-y-2 text-sm">
                @foreach ($posts as $post)
                    <li class="truncate">{{ $post->title }}</li>
                @endforeach
                @foreach ($community as $post)
                    <li class="truncate text-zinc-500">{{ Str::limit($post->body, 60) }}</li>
                @endforeach
            </ul>
        </div>
    </section>
</div>
