<?php

use App\Enums\Visibility;
use App\Models\StudentProfile;
use Livewire\Component;

new class extends Component
{
    public bool $is_public;

    public bool $show_bio;

    public bool $show_academic;

    public bool $show_skills;

    public bool $show_projects;

    public bool $show_certificates;

    public bool $show_links;

    public bool $show_email;

    public bool $show_location;
    public bool $hire_available;
    public string $hire_headline = '';
    public string $hire_preference = '';

    public function mount(): void
    {
        $profile = $this->profile();

        $this->is_public = (bool) $profile->is_public;
        $this->show_bio = (bool) $profile->show_bio;
        $this->show_academic = (bool) $profile->show_academic;
        $this->show_skills = (bool) $profile->show_skills;
        $this->show_projects = (bool) $profile->show_projects;
        $this->show_certificates = (bool) $profile->show_certificates;
        $this->show_links = (bool) $profile->show_links;
        $this->show_email = (bool) $profile->show_email;
        $this->show_location = (bool) $profile->show_location;
        $this->hire_available = (bool) $profile->hire_available;
        $this->hire_headline = (string) $profile->hire_headline;
        $this->hire_preference = (string) $profile->hire_preference;
    }

    public function save(): void
    {
        $this->profile()->update([
            'is_public' => $this->is_public,
            'show_bio' => $this->show_bio,
            'show_academic' => $this->show_academic,
            'show_skills' => $this->show_skills,
            'show_projects' => $this->show_projects,
            'show_certificates' => $this->show_certificates,
            'show_links' => $this->show_links,
            'show_email' => $this->show_email,
            'show_location' => $this->show_location,
            'hire_available' => $this->hire_available,
            'hire_headline' => $this->hire_headline ?: null,
            'hire_preference' => $this->hire_preference ?: null,
        ]);

        $this->dispatch('toast-show', heading: __('Portfolio settings saved'), text: $this->is_public ? __('Your profile is now public at the link below.') : __('Your profile is hidden.'), variant: 'success');
    }

    private function profile(): StudentProfile
    {
        $profile = auth()->user()?->studentProfile;
        abort_unless($profile, 404);

        return $profile;
    }

    public function render()
    {
        $profile = $this->profile();

        return $this->view([
            'profile' => $profile,
            'publicUrl' => $profile->user?->username ? route('students.show', $profile->user->username) : null,
            'portfolioProjectCount' => $profile->projects()->where('visibility', Visibility::PublicPortfolio->value)->count(),
            'skillsCount' => $profile->skills()->count(),
            'certificateCount' => $profile->certificates()->count(),
            'hasLink' => filled($profile->github_url) || filled($profile->linkedin_url) || filled($profile->website_url),
        ])->layout('layouts::app')->title(__('Portfolio'));
    }
};
?>

<div class="flex w-full flex-1 flex-col gap-6">
    <header>
        <flux:heading size="2xl">{{ __('Public portfolio') }}</flux:heading>
        <flux:text class="mt-1 block">{{ __('Control exactly what people who are not signed in can see. Email and location stay hidden unless you switch them on.') }}</flux:text>
    </header>

    <section class="premium-card p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold">{{ $is_public ? __('Portfolio is live') : __('Portfolio is private') }}</p>
                @if ($publicUrl)
                    <a href="{{ $publicUrl }}" target="_blank" rel="noopener" class="mt-1 block text-xs text-brand-600 hover:underline dark:text-brand-400">{{ $publicUrl }}</a>
                @else
                    <p class="mt-1 text-xs text-zinc-400">{{ __('A public link appears once you have a username.') }}</p>
                @endif
            </div>
            <flux:switch wire:model="is_public" />
        </div>

        <div class="mt-5 grid grid-cols-1 gap-3 md:grid-cols-2">
            @foreach ([
                ['show_bio', __('Bio'), $profile->bio ? __('Your short introduction') : __('Add a bio to enable this section')],
                ['show_skills', __('Skills'), $skillsCount.' '.__('recorded')],
                ['show_projects', __('Projects'), $portfolioProjectCount.' '.__('marked public')],
                ['show_certificates', __('Certificates'), $certificateCount.' '.__('earned')],
                ['show_academic', __('Academic details'), __('Institution, programme and level')],
                ['show_links', __('Links'), $hasLink ? __('GitHub, LinkedIn, website') : __('Add links to enable this section')],
                ['show_email', __('Email address'), __('Off by default — only show it if you want contact by email')],
                ['show_location', __('Location'), __('Off by default')],
            ] as [$field, $label, $hint])
                <div class="flex items-center justify-between rounded-2xl border border-zinc-900/10 px-4 py-3 dark:border-white/10">
                    <div>
                        <p class="text-sm font-medium">{{ $label }}</p>
                        <p class="text-xs text-zinc-400">{{ $hint }}</p>
                    </div>
                    <flux:switch wire:model="{{ $field }}" />
                </div>
            @endforeach
        </div>

        <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 dark:border-emerald-900 dark:bg-emerald-950/30"><div class="flex items-center justify-between gap-4"><div><p class="font-semibold">Hire-me listing</p><p class="text-sm text-zinc-500">Opt in to appear on the public hire page. Portfolio must also be public.</p></div><flux:switch wire:model="hire_available" /></div><div class="mt-4 grid gap-4 md:grid-cols-2"><flux:input wire:model="hire_headline" label="Hire headline" placeholder="Laravel developer · SIWES graduate" /><flux:input wire:model="hire_preference" label="Work preference" placeholder="Remote / Akure / Hybrid" /></div></div>
        <flux:button wire:click="save" wire:loading.attr="disabled" variant="primary" class="mt-5">
            {{ __('Save portfolio settings') }}
        </flux:button>
    </section>
</div>
