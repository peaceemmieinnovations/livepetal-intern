@props(['title' => null, 'description' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white font-sans text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">
        <div class="flex min-h-screen flex-col">
            @php
                $publicNav = [
                    ['label' => __('Courses'), 'route' => 'courses.index'],
                    ['label' => __('Community'), 'route' => 'community.index'],
                    ['label' => __('Insights'), 'route' => 'blog.index'],
                    ['label' => __('Founding cohort'), 'route' => 'founding.index'],
                    ['label' => __('Products'), 'route' => 'products.index'],
                    ['label' => __('Stories'), 'route' => 'stories.index'],
                    ['label' => __('Opportunities'), 'route' => 'opportunities.index'],
                    ['label' => __('Services'), 'route' => 'services.index'],
                    ['label' => __('Hire an Expert'), 'route' => 'hire'],
                ];
            @endphp

            <header data-site-header class="sticky top-0 z-40 border-b border-white/10 bg-zinc-950/85 backdrop-blur-xl">
                <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-2 px-3 sm:gap-4 sm:px-6 lg:px-8">
                    <a href="{{ route('home') }}" wire:navigate class="flex shrink-0 items-center gap-2 text-[13px] font-bold tracking-tight text-white sm:gap-2.5 sm:text-sm">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-[10px] bg-brand-600 text-white shadow-lg shadow-brand-900/40 sm:size-9 sm:rounded-xl">
                            <x-app-logo-icon class="size-5 fill-current sm:size-6" />
                        </span>
                        <span class="whitespace-nowrap">LivePetal <span class="text-brand-400">Intern</span></span>
                    </a>

                    <nav class="hidden items-center gap-6 text-sm font-medium text-zinc-300 lg:flex">
                        @foreach (collect($publicNav)->filter(fn (array $item): bool => Route::has($item['route'])) as $item)
                            <a href="{{ route($item['route']) }}" wire:navigate
                               class="{{ request()->routeIs($item['route']) ? 'text-brand-400' : 'transition hover:text-white' }}">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </nav>

                    <div class="flex shrink-0 items-center gap-2">
                        @auth
                            <flux:button :href="route(auth()->user()->dashboardRouteName())" variant="primary" size="sm" wire:navigate>
                                {{ __('Dashboard') }}
                            </flux:button>
                        @else
                            <a href="{{ route('login') }}" wire:navigate class="inline-flex h-9 shrink-0 items-center whitespace-nowrap rounded-lg px-2 text-[13px] font-semibold text-white transition hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-400 sm:px-3 sm:text-sm">
                                {{ __('Sign in') }}
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" wire:navigate class="inline-flex h-9 shrink-0 items-center whitespace-nowrap rounded-lg bg-brand-600 px-2.5 text-[13px] font-semibold text-white shadow-lg shadow-brand-900/40 transition hover:bg-brand-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-400 sm:px-3.5 sm:text-sm">
                                    {{ __('Create account') }}
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>

                <nav aria-label="Primary" class="flex snap-x items-center gap-1 overflow-x-auto overscroll-x-contain border-t border-white/10 px-3 py-1.5 text-sm font-medium text-zinc-200 [mask-image:linear-gradient(to_right,black_92%,transparent)] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden lg:hidden">
                    @foreach (collect($publicNav)->filter(fn (array $item): bool => Route::has($item['route'])) as $item)
                        <a href="{{ route($item['route']) }}" wire:navigate
                           class="shrink-0 snap-start whitespace-nowrap rounded-full px-2.5 py-1.5 transition {{ request()->routeIs($item['route']) ? 'bg-brand-600/20 text-brand-300' : 'hover:bg-white/10 hover:text-white' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </header>

            <main data-page-main class="flex-1">
                {{ $slot }}
            </main>

            <footer class="border-t border-zinc-200 dark:border-zinc-800">
                <div class="mx-auto grid w-full max-w-7xl gap-10 px-4 py-12 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">
                    <div class="sm:col-span-2 lg:col-span-1">
                        <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-2.5 text-sm font-semibold">
                            <span class="flex size-9 items-center justify-center rounded-xl bg-brand-600 text-white">
                                <x-app-logo-icon class="size-6 fill-current" />
                            </span>
                            <span>LivePetal Intern</span>
                        </a>
                        <p class="mt-4 text-sm leading-6 text-zinc-500 dark:text-zinc-400">
                            {{ __('Courses, quizzes, a six-month skill plan, honest daily records and verified portfolios for LivePetal IT students.') }}
                        </p>
                        <p class="mt-3 text-sm text-zinc-500 dark:text-zinc-400">
                            {{ __('Initiated by the founding LivePetal IT cohort, built with PEl.') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">{{ __('Learn') }}</p>
                        <ul class="mt-4 space-y-3 text-sm">
                            <li><a href="{{ route('courses.index') }}" wire:navigate class="text-zinc-600 hover:text-brand-600 dark:text-zinc-300">{{ __('Courses & quizzes') }}</a></li>
                            <li><a href="{{ route('community.index') }}" wire:navigate class="text-zinc-600 hover:text-brand-600 dark:text-zinc-300">{{ __('Community') }}</a></li>
                            <li><a href="{{ route('blog.index') }}" wire:navigate class="text-zinc-600 hover:text-brand-600 dark:text-zinc-300">{{ __('Insights') }}</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">{{ __('Programme') }}</p>
                        <ul class="mt-4 space-y-3 text-sm">
                            <li><a href="{{ route('home') }}#six-month-plan" wire:navigate class="text-zinc-600 hover:text-brand-600 dark:text-zinc-300">{{ __('Six-month plan') }}</a></li>
                            <li><a href="{{ route('founding.index') }}" wire:navigate class="text-zinc-600 hover:text-brand-600 dark:text-zinc-300">{{ __('Founding cohort') }}</a></li>
                            <li><a href="{{ route('products.index') }}" wire:navigate class="text-zinc-600 hover:text-brand-600 dark:text-zinc-300">{{ __('Products') }}</a></li>
                            <li><a href="{{ route('hire') }}" wire:navigate class="text-zinc-600 hover:text-brand-600 dark:text-zinc-300">{{ __('Hire an expert') }}</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">{{ __('Contact') }}</p>
                        <ul class="mt-4 space-y-3 text-sm">
                            <li><a href="mailto:hello@livepetalintern.com.ng" class="text-zinc-600 hover:text-brand-600 dark:text-zinc-300">hello@livepetalintern.com.ng</a></li>
                            <li><a href="mailto:support@livepetalintern.com.ng" class="text-zinc-600 hover:text-brand-600 dark:text-zinc-300">support@livepetalintern.com.ng</a></li>
                            <li><a href="mailto:careers@livepetalintern.com.ng" class="text-zinc-600 hover:text-brand-600 dark:text-zinc-300">careers@livepetalintern.com.ng</a></li>
                            <li><a href="{{ route('login') }}" wire:navigate class="text-zinc-600 hover:text-brand-600 dark:text-zinc-300">{{ __('Sign in') }}</a></li>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-zinc-200 px-4 py-8 sm:px-6 lg:px-8 dark:border-zinc-800">
                    <div class="mx-auto grid w-full max-w-7xl items-center gap-5 lg:grid-cols-2">
                        <div><p class="text-lg font-extrabold">{{ __('Get LivePetal in your inbox') }}</p>
                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('Course drops, cohort stories and practical IT growth. Unsubscribe anytime.') }}</p></div>
                        <form method="POST" action="{{ route('newsletter.subscribe') }}" class="flex flex-col gap-3 sm:flex-row">@csrf
                            <input type="email" name="email" required placeholder="you@example.com" class="min-w-0 flex-1 rounded-full border border-zinc-300 bg-white px-5 py-3 text-sm text-zinc-900 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white">
                            <button class="rounded-full bg-brand-600 px-6 py-3 text-sm font-bold text-white hover:bg-brand-500">{{ __('Subscribe') }}</button>
                        </form>
                        @if(session('newsletter-status'))<p class="text-sm font-semibold text-brand-500">{{ session('newsletter-status') }}</p>@endif
                    </div>
                </div>
                <div class="border-t border-zinc-200 dark:border-zinc-800">
                    <div class="mx-auto flex w-full max-w-7xl flex-col gap-2 px-4 py-6 text-xs text-zinc-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8 dark:text-zinc-400">
                        <p>&copy; {{ date('Y') }} LivePetal Intern. {{ __('Learn it. Build it. Prove it.') }}</p>
                        <p>{{ __('Built with PEl for honest trainee documentation.') }}</p>
                    </div>
                </div>
            </footer>

            @persist('toast')
                <flux:toast.group>
                    <flux:toast />
                </flux:toast.group>
            @endpersist

            @fluxScripts
        </div>
    </body>
</html>
