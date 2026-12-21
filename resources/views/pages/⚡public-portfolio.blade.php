<?php

use App\Enums\Visibility;
use App\Models\StudentProfile;
use Livewire\Component;

new class extends Component
{
    public string $username = '';

    public function render()
    {
        $profile = StudentProfile::query()
            ->with(['user:id,name,username,avatar_path,email', 'institution', 'programme', 'department', 'cohort', 'skills.skill'])
            ->publicProfiles()
            ->whereHas('user', fn ($query) => $query->where('username', $this->username))
            ->first();

        abort_unless($profile, 404);

        return $this->view([
            'profile' => $profile,
            'stories' => $profile->show_experience ? $profile->experiences()->published()->latest('published_at')->get() : collect(),
            'projects' => $profile->projects()
                ->where('visibility', Visibility::PublicPortfolio->value)
                ->orderByDesc('updated_at')
                ->get(),
        ])->layout('layouts::public')->title(__(':name — Portfolio', ['name' => $profile->user->name]));
    }
};
?>

<div>
    <section class="relative isolate overflow-hidden bg-zinc-950">
        <div class="hero-grid absolute inset-0 opacity-30" aria-hidden="true"></div>
        <div class="hero-orb absolute -right-20 top-0 size-72 rounded-full bg-brand-500/25 blur-3xl" aria-hidden="true"></div>
        <div class="relative mx-auto flex w-full max-w-5xl flex-col items-center px-4 py-16 text-center sm:px-6 lg:px-8">
            <flux:avatar name="{{ $profile->user->name }}" size="xl" class="ring-4 ring-brand-500/40" />
            <p class="mt-6 text-sm font-semibold uppercase tracking-[0.2em] text-brand-300">{{ __('LivePetal Intern portfolio') }}</p>
            <h1 class="mt-3 text-4xl font-semibold tracking-tight text-white">{{ $profile->user->name }}</h1>
            @if ($profile->cohort)
                <p class="mt-2 text-zinc-300">{{ $profile->cohort->name }}</p>
            @endif
            <div class="mt-4 flex flex-wrap justify-center gap-x-5 gap-y-2 text-sm text-zinc-400">
                @if ($profile->show_email && $profile->user->email)
                    <a href="mailto:{{ $profile->user->email }}" class="hover:text-brand-300">{{ $profile->user->email }}</a>
                @endif
                @if ($profile->show_location && $profile->location)
                    <span>{{ $profile->location }}</span>
                @endif
            </div>
            @if($profile->hire_available)<p class="mt-5 rounded-full bg-emerald-400/15 px-4 py-2 text-sm font-semibold text-emerald-300">Available for hire{{ $profile->hire_headline ? ' · '.$profile->hire_headline : '' }}</p>@endif
            @if ($profile->show_bio && $profile->bio)
                <p class="mt-6 max-w-2xl leading-7 text-zinc-300">{{ $profile->bio }}</p>
            @endif
        </div>
    </section>

    <div class="mx-auto w-full max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
        @if ($profile->show_skills && $profile->skills->isNotEmpty())
            <section>
                <flux:heading size="xl">{{ __('Skills') }}</flux:heading>
                <div class="mt-5 flex flex-wrap gap-2">
                    @foreach ($profile->skills as $entry)
                        <span class="rounded-full border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-medium text-brand-800 dark:border-brand-800 dark:bg-brand-950/50 dark:text-brand-200">
                            {{ $entry->skill->name }} · {{ $entry->level->label() }}@if ($entry->is_verified) · ✓ {{ __('verified') }}@endif
                        </span>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($profile->show_projects && $projects->isNotEmpty())
            <section class="mt-14">
                <flux:heading size="xl">{{ __('Projects') }}</flux:heading>
                <div class="mt-6 grid gap-5 md:grid-cols-2">
                    @foreach ($projects as $project)
                        <article class="premium-card p-6">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="font-semibold">{{ $project->name }}</h3>
                                @if ($project->review_status->value === 'verified')
                                    <flux:badge color="emerald" size="sm">{{ __('Verified') }}</flux:badge>
                                @endif
                            </div>
                            @if ($project->description)
                                <p class="mt-2 text-sm leading-6 text-zinc-600 dark:text-zinc-400">{{ Str::limit($project->description, 220) }}</p>
                            @endif
                            @if ($project->technologies)
                                <div class="mt-4 flex flex-wrap gap-1.5">
                                    @foreach ($project->technologies as $tech)
                                        <span class="rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">{{ $tech }}</span>
                                    @endforeach
                                </div>
                            @endif
                            <div class="mt-5 flex flex-wrap gap-4 text-sm">
                                @if ($project->repository_url)
                                    <a href="{{ $project->repository_url }}" target="_blank" rel="noopener" class="font-medium text-brand-600 hover:underline dark:text-brand-400">{{ __('Source code') }}</a>
                                @endif
                                @if ($project->live_url)
                                    <a href="{{ $project->live_url }}" target="_blank" rel="noopener" class="font-medium text-brand-600 hover:underline dark:text-brand-400">{{ __('Live demo') }}</a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        @if($stories->isNotEmpty())<section class="mt-14"><flux:heading size="xl">Student experience</flux:heading><div class="mt-6 grid gap-5 md:grid-cols-2">@foreach($stories as $story)<article class="premium-card overflow-hidden">@if($story->embedUrl())<iframe src="{{ $story->embedUrl() }}" class="aspect-video w-full" loading="lazy" allowfullscreen></iframe>@elseif($story->isDirectVideo())<video controls preload="metadata" playsinline class="aspect-video w-full object-cover"><source src="{{ $story->video_url }}"></video>@endif<div class="p-6"><h3 class="font-semibold">{{ $story->title }}</h3><p class="mt-2 text-sm">{{ $story->summary }}</p></div></article>@endforeach</div></section>@endif
        @if ($profile->show_academic && ($profile->institution || $profile->programme))
            <section class="mt-14">
                <flux:heading size="xl">{{ __('Education') }}</flux:heading>
                <p class="mt-4 text-zinc-600 dark:text-zinc-300">
                    {{ $profile->institution?->name }}
                    @if ($profile->programme) · {{ $profile->programme->name }} @endif
                    @if ($profile->level) · {{ __('Level') }} {{ $profile->level }} @endif
                </p>
            </section>
        @endif

        @if ($profile->show_links && ($profile->github_url || $profile->linkedin_url || $profile->website_url))
            <section class="mt-14 flex flex-wrap gap-3">
                @if ($profile->github_url)
                    <flux:button :href="$profile->github_url" target="_blank" rel="noopener" variant="ghost" class="border border-zinc-200 dark:border-zinc-800">{{ __('GitHub') }}</flux:button>
                @endif
                @if ($profile->linkedin_url)
                    <flux:button :href="$profile->linkedin_url" target="_blank" rel="noopener" variant="ghost" class="border border-zinc-200 dark:border-zinc-800">{{ __('LinkedIn') }}</flux:button>
                @endif
                @if ($profile->website_url)
                    <flux:button :href="$profile->website_url" target="_blank" rel="noopener" variant="ghost" class="border border-zinc-200 dark:border-zinc-800">{{ __('Website') }}</flux:button>
                @endif
            </section>
        @endif
    </div>
</div>
