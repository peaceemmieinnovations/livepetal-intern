<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-zinc-50 pb-24 dark:bg-zinc-950 lg:pb-0">
        <flux:header container class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden mr-2" icon="bars-2" inset="left" />

            <x-app-logo href="{{ route('dashboard') }}" wire:navigate />

            <flux:navbar class="-mb-px max-lg:hidden">
                <flux:navbar.item icon="layout-grid" :href="route(auth()->user()->dashboardRouteName())" :current="request()->routeIs(auth()->user()->dashboardRouteName())" wire:navigate>
                    {{ __('Dashboard') }}
                </flux:navbar.item>
            </flux:navbar>

            <flux:spacer />

            <flux:navbar class="me-1.5 space-x-0.5 rtl:space-x-reverse py-0!">
                <flux:tooltip :content="__('Search')" position="bottom">
                    <flux:navbar.item class="!h-10 [&>div>svg]:size-5" icon="magnifying-glass" :href="route('courses.index')" wire:navigate :label="__('Search')" />
                </flux:tooltip>
            </flux:navbar>

            <x-desktop-user-menu />
        </flux:header>

        <!-- Mobile Menu -->
        <flux:sidebar collapsible="mobile" sticky class="lg:hidden border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                @include('partials.app-nav')
            </flux:sidebar.nav>

            <flux:spacer />

        </flux:sidebar>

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
