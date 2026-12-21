<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-zinc-50 pb-24 dark:bg-zinc-950 lg:pb-0">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                @include('partials.app-nav')
            </flux:sidebar.nav>

            <flux:spacer />

            <div class="px-3 pb-3">
                <span class="inline-flex items-center rounded-full border border-zinc-300 bg-white px-2.5 py-1 text-xs font-semibold text-zinc-600 dark:border-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">
                    {{ auth()->user()->role->label() }}
                </span>
            </div>


            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        <nav class="lp-bottom-nav" aria-label="App">
            <a href="{{ route(auth()->user()->dashboardRouteName()) }}" wire:navigate class="{{ request()->routeIs(auth()->user()->dashboardRouteName()) ? 'is-current' : '' }}"><span aria-hidden="true">⌂</span>{{ __('Home') }}</a>
            <a href="{{ route('courses.index') }}" wire:navigate class="{{ request()->routeIs('courses.*') ? 'is-current' : '' }}"><span aria-hidden="true">🎓</span>{{ __('Courses') }}</a>
            <a href="{{ route('community.index') }}" wire:navigate class="{{ request()->routeIs('community.*') ? 'is-current' : '' }}"><span aria-hidden="true">💬</span>{{ __('Community') }}</a>
            <a href="{{ route('home') }}" wire:navigate><span aria-hidden="true">✦</span>{{ __('Site') }}</a>
        </nav>


        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
