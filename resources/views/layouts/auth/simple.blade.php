<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-zinc-950 font-sans antialiased">
        <div class="relative isolate flex min-h-svh flex-col items-center justify-center gap-6 overflow-hidden p-6 md:p-10">
            <div class="hero-grid absolute inset-0 opacity-25" aria-hidden="true"></div>
            <div class="hero-orb absolute -left-24 top-10 size-72 rounded-full bg-brand-500/25 blur-3xl" aria-hidden="true"></div>
            <div class="hero-orb-delay absolute -right-20 bottom-0 size-80 rounded-full bg-cyan-400/15 blur-3xl" aria-hidden="true"></div>

            <div class="relative flex w-full max-w-md flex-col gap-6">
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-3 font-medium text-white" wire:navigate>
                    <span class="flex size-14 items-center justify-center rounded-2xl bg-brand-600 shadow-xl shadow-brand-900/50">
                        <x-app-logo-icon class="size-9 fill-current text-white" />
                    </span>
                    <span class="text-lg font-semibold">LivePetal <span class="text-brand-400">Intern</span></span>
                    <span class="text-sm text-zinc-400">{{ __('Learn it. Build it. Prove it.') }}</span>
                </a>

                <div class="glass-panel p-6 shadow-2xl shadow-black/40 sm:p-8">
                    <div class="flex flex-col gap-6">
                        {{ $slot }}
                    </div>
                </div>

                <p class="text-center text-xs text-zinc-500">{{ __('Initiated by the founding LivePetal IT cohort, built with PEl.') }}</p>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
