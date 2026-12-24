<?php

use App\Concerns\ProfileValidationRules;
use App\Models\EmailPreference;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Profile settings')] class extends Component {
    use ProfileValidationRules;

    public string $name = '';
    public string $email = '';
    public bool $courseUpdates = true;
    public bool $quizResults = true;
    public bool $certificates = true;
    public bool $weeklyDigest = true;
    public bool $newsletter = true;

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
        $preference = EmailPreference::forUser(Auth::user());
        $this->courseUpdates = $preference->course_updates;
        $this->quizResults = $preference->quiz_results;
        $this->certificates = $preference->certificates;
        $this->weeklyDigest = $preference->weekly_digest;
        $this->newsletter = $preference->newsletter;
    }

    public function updateEmailPreferences(): void
    {
        EmailPreference::forUser(Auth::user())->update([
            'course_updates' => $this->courseUpdates,
            'quiz_results' => $this->quizResults,
            'certificates' => $this->certificates,
            'weekly_digest' => $this->weeklyDigest,
            'newsletter' => $this->newsletter,
        ]);
        \App\Http\Controllers\NewsletterController::syncSubscriber(Auth::user(), $this->newsletter);
        Flux::toast(variant: 'success', text: __('Email preferences updated.'));
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate($this->profileRules($user->id));

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
            // The linked Google identity proved the old address, not the
            // new one; unlink so it cannot re-verify the new email.
            $user->google_id = null;
        }

        $user->save();

        Flux::toast(variant: 'success', text: __('Profile updated.'));
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        return Auth::user() instanceof MustVerifyEmail && ! Auth::user()->hasVerifiedEmail();
    }

    #[Computed]
    public function showDeleteUser(): bool
    {
        return ! Auth::user() instanceof MustVerifyEmail
            || (Auth::user() instanceof MustVerifyEmail && Auth::user()->hasVerifiedEmail());
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Profile settings') }}</flux:heading>

    <x-pages::settings.layout :heading="__('Profile')" :subheading="__('Update your name and email address')">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus autocomplete="name" />

            <div>
                <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />

                @if ($this->hasUnverifiedEmail)
                    <div>
                        <flux:text class="mt-4">
                            {{ __('Your email address is unverified.') }}

                            <flux:link class="text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification">
                                {{ __('Click here to re-send the verification email.') }}
                            </flux:link>
                        </flux:text>

                        @if (session('status') === 'verification-link-sent')
                            <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </flux:text>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full" data-test="update-profile-button">
                        {{ __('Save') }}
                    </flux:button>
                </div>

            </div>
        </form>

        <form wire:submit="updateEmailPreferences" class="my-8 w-full space-y-4">
            <flux:heading level="3">{{ __('Email preferences') }}</flux:heading>
            <flux:text>{{ __('Choose optional updates. Verification, password and approval emails always send.') }}</flux:text>
            @foreach ([['courseUpdates', __('Course enrolment and progress')], ['quizResults', __('Quiz results')], ['certificates', __('Certificates')], ['weeklyDigest', __('Weekly digest')], ['newsletter', __('Newsletter')]] as [$field, $label])
                <label class="flex items-center gap-3 text-sm"><input type="checkbox" wire:model="{{ $field }}" class="size-4 accent-emerald-600"> {{ $label }}</label>
            @endforeach
            <flux:button variant="primary" type="submit">{{ __('Save email preferences') }}</flux:button>
        </form>

        @if ($this->showDeleteUser)
            <livewire:pages::settings.delete-user-form />
        @endif
    </x-pages::settings.layout>
</section>
