<x-layouts::auth :title="__('Sign in')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Sign in to LivePetal Intern')" :description="__('Use Google, or enter the email address and password for your account.')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />


        <a href="{{ route('auth.google') }}" class="flex w-full items-center justify-center gap-3 rounded-xl border border-zinc-300 bg-white px-4 py-3 text-sm font-semibold text-zinc-900 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white"><span aria-hidden="true" class="grid size-6 place-items-center rounded-full bg-white font-bold text-[#4285f4] shadow-sm">G</span>{{ __('Continue with Google') }}</a><div class="flex items-center gap-3 text-xs uppercase tracking-widest text-zinc-400"><span class="h-px flex-1 bg-zinc-200 dark:bg-zinc-800"></span>{{ __('or') }}<span class="h-px flex-1 bg-zinc-200 dark:bg-zinc-800"></span></div>
<form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="you@example.com"
            />

            <!-- Password -->
            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Password')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Password')"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link class="absolute top-0 text-sm end-0" :href="route('password.request')" wire:navigate>
                        {{ __('Forgot your password?') }}
                    </flux:link>
                @endif
            </div>

            <!-- Remember Me -->
            <flux:checkbox name="remember" :label="__('Remember me')" :checked="old('remember')" />

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full" data-test="login-button">
                    {{ __('Sign in') }}
                </flux:button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-400">
                <span>{{ __('New to LivePetal Intern?') }}</span>
                <flux:link :href="route('register')" wire:navigate>{{ __('Create a free account') }}</flux:link>
            </div>
        @endif
    </div>
</x-layouts::auth>
