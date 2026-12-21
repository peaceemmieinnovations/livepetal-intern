<x-layouts::public :title="__('SIWES training, honestly documented')">
    {{-- Hero --}}
    <section data-motion-hero data-cinematic data-hero-v3 class="lp-hero-v3 relative isolate overflow-hidden">
        <div class="hero-grid absolute inset-0 opacity-30" aria-hidden="true"></div>
        <div data-depth="-26" class="hero-orb absolute -left-24 top-8 size-72 rounded-full bg-lime-400/25 blur-3xl" aria-hidden="true"></div>
        <div data-depth="22" class="hero-orb-delay absolute -right-20 bottom-0 size-80 rounded-full bg-rose-400/20 blur-3xl" aria-hidden="true"></div>
        <div class="relative mx-auto grid w-full max-w-7xl gap-12 px-4 py-16 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:gap-16 lg:px-8 lg:py-24">
            <div class="max-w-2xl">
                <flux:badge data-hero-badge size="sm" pill class="mb-6 border border-white/15 bg-white/10 text-zinc-100">
                    <flux:icon name="sparkles" variant="micro" class="me-1 text-brand-400" />
                    {{ __('For LivePetal IT students') }}
                </flux:badge>
                <p><span class="lp-eyebrow-v3">{{ __('A better way to do SIWES') }}</span></p>
                <h1 data-hero-title class="lp-hero-title-v3 mt-6"><span class="lp-line block whitespace-nowrap">{{ __('Learn it.') }}</span><span class="lp-line lp-grad-lime block whitespace-nowrap">{{ __('Build it.') }}</span><span class="lp-line lp-grad-petal block whitespace-nowrap">{{ __('Prove it.') }}</span></h1>
                <flux:text data-hero-copy size="xl" class="mt-6 block max-w-xl text-emerald-50/85">
                    {{ __('Courses and quizzes, a six-month skill plan, daily records that compile into your IT report and slides, and a public portfolio of real work.') }}
                </flux:text>

                <div data-hero-cta class="mt-9 flex flex-wrap items-center gap-3">
                    @auth
                        <flux:button :href="route(auth()->user()->dashboardRouteName())" variant="primary" wire:navigate data-magnetic class="shadow-lg shadow-brand-900/40">
                            {{ __('Go to your dashboard') }}
                        </flux:button>
                    @else
                        @if (Route::has('register'))
                            <flux:button :href="route('register')" variant="primary" wire:navigate data-magnetic class="shadow-lg shadow-brand-900/40">
                                {{ __('Create a free account') }}
                            </flux:button>
                        @endif
                    @endauth
                    <flux:button :href="route('courses.index')" variant="ghost" wire:navigate class="border border-white/20 text-white hover:bg-white/10">
                        {{ __('Browse courses') }}
                    </flux:button>
                    <flux:button href="#founding-cohort" variant="ghost" class="text-brand-300 hover:bg-white/10">
                        {{ __('Meet the founding cohort') }}
                    </flux:button>
                </div>
                <div class="mt-10 flex flex-wrap gap-x-7 gap-y-3 text-sm text-zinc-300">
                    <span class="inline-flex items-center gap-2"><span class="size-2 rounded-full bg-brand-400"></span>{{ __('Full access for approved LivePetal students') }}</span>
                    <span class="inline-flex items-center gap-2"><span class="size-2 rounded-full bg-amber-400"></span>{{ __('Initiated by the founding cohort, built with PEl') }}</span>
                </div>
                <div class="mt-8 flex flex-wrap gap-2.5">
                    <span class="lp-chip"><b>6</b> {{ __('months, planned') }}</span>
                    <span class="lp-chip"><b>Daily</b> {{ __('records → report') }}</span>
                    <span class="lp-chip"><b>Real</b> {{ __('projects, verified') }}</span>
                </div>
                <p class="mt-10 hidden lg:block"><span class="lp-scroll-cue">{{ __('Scroll the journey') }}</span></p>
            </div>

            <div class="relative mx-auto w-full max-w-xl lg:max-w-none">
                <div class="absolute -inset-4 rounded-[2rem] bg-brand-500/20 blur-2xl" aria-hidden="true"></div>
                <div class="relative grid grid-cols-12 gap-3 sm:gap-4">
                    <figure data-hero-figure data-depth="12" data-parallax="0.05" class="lp-arch lp-photo-ring col-span-7 overflow-hidden border border-amber-100/25 bg-emerald-950">
                        <img src="/images/founding/group-7.svg" alt="{{ __('The founding LivePetal IT cohort') }}" class="h-72 w-full object-cover sm:h-96" />
                        <figcaption class="px-4 py-3 text-xs text-zinc-300">{{ __('The founding cohort') }}</figcaption>
                    </figure>
                    <div class="col-span-5 flex flex-col gap-3 sm:gap-4">
                        <figure data-hero-figure data-depth="-16" data-parallax="0.11" class="lp-photo-ring overflow-hidden rounded-[2rem] border border-lime-200/25 bg-emerald-950">
                            <img src="/images/founding/goodnews-teaching.svg" alt="{{ __('Goodnews teaching students') }}" class="h-36 w-full object-cover sm:h-48" />
                        </figure>
                        <div data-float-card data-depth="18" class="glass-panel border border-amber-200/25 p-5 sm:p-6">
                            <p class="text-sm font-semibold text-white">{{ __('Founding cohort') }}</p>
                            <p class="mt-2 text-sm leading-6 text-zinc-200">Abel · Timmy · Marvellous · Goodnews · Kenny · Heskay · Messianic Pen · Peace</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="lp-marquee border-b border-white/10 bg-zinc-950 py-5 text-zinc-300" aria-label="{{ __('What you will practise') }}">
        <div class="lp-marquee-track">
            @foreach (array_merge($skills = ['Web development', 'Mobile apps', 'APIs', 'Databases', 'Testing', 'Portfolio', 'Daily records', 'SIWES report', 'Presentation slides'], $skills) as $skill)
                <span class="lp-marquee-item" @if ($loop->index >= count($skills)) aria-hidden="true" @endif>{{ __($skill) }}</span>
            @endforeach
        </div>
    </div>

    {{-- Honest stats, only when real --}}
    @if (! empty($stats))
        <section class="border-y border-zinc-200 bg-gradient-to-r from-brand-50 via-white to-cyan-50 dark:border-zinc-800 dark:from-brand-950/40 dark:via-zinc-950 dark:to-zinc-950">
            <div class="mx-auto grid w-full max-w-7xl grid-cols-2 gap-8 px-4 py-10 sm:px-6 lg:grid-cols-4 lg:px-8">
                @foreach ($stats as $stat)
                    <div class="text-center">
                        <p data-counter="{{ $stat['value'] }}" aria-label="{{ $stat['value'] }} {{ $stat['label'] }}" class="text-3xl font-bold tabular-nums text-brand-700 dark:text-brand-400">{{ $stat['value'] }}</p>
                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Two tracks --}}
    <section data-reveal="clip" class="mx-auto w-full max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <p class="eyebrow">{{ __('Two ways in') }}</p>
        <h2 data-split class="mt-4 text-3xl font-semibold tracking-tight">{{ __('Built for LivePetal students, open to learners') }}</h2>
        <div data-reveal-group class="mt-10 grid gap-6 lg:grid-cols-2">
            <article data-tilt class="premium-card p-8">
                <flux:icon name="academic-cap" class="size-8 text-brand-600 dark:text-brand-400" />
                <h3 class="mt-5 text-xl font-semibold">{{ __('LivePetal IT student') }}</h3>
                <p class="mt-3 leading-7 text-zinc-600 dark:text-zinc-400">{{ __('Approved students get full access: every course and quiz, a personal six-month skill plan, daily activity records, supervisor verification, report and slide generation, and a public portfolio.') }}</p>
                <ul class="mt-5 space-y-2 text-sm text-zinc-600 dark:text-zinc-300">
                    <li>✓ {{ __('Six-month plan with monthly milestones') }}</li>
                    <li>✓ {{ __('Daily log → IT report + presentation slides') }}</li>
                    <li>✓ {{ __('Verified projects, skills and certificates') }}</li>
                </ul>
            </article>
            <article data-tilt class="premium-card p-8">
                <flux:icon name="globe-alt" class="size-8 text-brand-600 dark:text-brand-400" />
                <h3 class="mt-5 text-xl font-semibold">{{ __('External learner') }}</h3>
                <p class="mt-3 leading-7 text-zinc-600 dark:text-zinc-400">{{ __('Start with free courses, ask questions in the community, and earn a verifiable certificate when you finish. Internship access is approved by the programme team.') }}</p>
                <ul class="mt-5 space-y-2 text-sm text-zinc-600 dark:text-zinc-300">
                    <li>✓ {{ __('Free courses with quizzes') }}</li>
                    <li>✓ {{ __('Community questions and answers') }}</li>
                    <li>✓ {{ __('Certificate verification by serial number') }}</li>
                </ul>
            </article>
        </div>
    </section>

    {{-- Six-month plan --}}
    <section data-story id="six-month-plan" class="scroll-mt-24 border-y border-zinc-200 bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-900/40">
        <div class="mx-auto w-full max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="story-head">
                <p class="eyebrow">{{ __('The six-month plan') }}</p>
                <h2 data-split class="mt-4 text-3xl font-semibold tracking-tight">{{ __('One skill journey, month by month') }}</h2>
                <div class="story-rail mt-8 hidden h-24 lg:block" aria-hidden="true"><span class="story-rail-fill"></span></div>
            </div>
            <div data-horizontal class="lp-hwrap mt-10"><div class="lp-htrack">
                @foreach ([
                    ['Month 1', 'Foundations', 'Set up tools, learn the workflow, ship something small.'],
                    ['Month 2', 'Core skills', 'Courses and quizzes on your chosen track.'],
                    ['Month 3', 'Build', 'A real project with supervisor feedback.'],
                    ['Month 4', 'Deepen', 'Harder problems, community teaching, portfolio polish.'],
                    ['Month 5', 'Showcase', 'Present progress, verify projects and skills.'],
                    ['Month 6', 'Prove it', 'Compile your report and slides from honest daily records.'],
                ] as [$month, $title, $body])
                    <article data-story-step data-tilt class="premium-card p-6">
                        <p class="text-xs font-semibold uppercase tracking-wider text-brand-600 dark:text-brand-400">{{ $month }}</p>
                        <h3 class="mt-3 font-semibold">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-6 text-zinc-600 dark:text-zinc-400">{{ $body }}</p>
                    </article>
                @endforeach
            </div></div>
        </div>
    </section>

    {{-- Featured courses --}}
    <section class="mx-auto w-full max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 data-split class="text-3xl font-semibold tracking-tight">{{ __('Start with a course') }}</h2>
                <flux:text class="mt-3 block">{{ __('Self-paced, free and built around what an intern actually ships.') }}</flux:text>
            </div>
            <flux:button :href="route('courses.index')" variant="ghost" wire:navigate class="hidden sm:inline-flex">{{ __('View all courses') }}</flux:button>
        </div>

        @if ($featuredCourses->isEmpty())
            <flux:callout icon="academic-cap" class="mt-10">{{ __('Courses are being added. Check back soon.') }}</flux:callout>
        @else
            <div data-reveal-group class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featuredCourses as $course)
                    <article data-course-card data-tilt class="premium-card relative flex flex-col overflow-hidden p-6">
                        <div class="flex items-center justify-between gap-3">
                            <flux:badge :color="$course->level->badgeVariant()" size="sm" inset="top bottom" class="lp-badge-contrast">{{ $course->level->label() }}</flux:badge>
                            <span class="text-xs text-zinc-500 dark:text-zinc-400">{{ __(':minutes min', ['minutes' => $course->estimated_minutes]) }}</span>
                        </div>
                        <h3 class="mt-6 text-lg font-semibold">
                            <a href="{{ route('courses.show', $course) }}" wire:navigate class="hover:text-brand-600 dark:hover:text-brand-400">{{ $course->title }}</a>
                        </h3>
                        <p class="mt-2 flex-1 text-sm leading-6 text-zinc-600 dark:text-zinc-400">{{ $course->summary }}</p>
                        <div class="mt-5 flex items-center justify-between text-xs text-zinc-500 dark:text-zinc-400">
                            <span>{{ __(':count modules', ['count' => $course->module_count ?? 0]) }}</span>
                            <span>{{ $course->skill?->name ?? __('General') }}</span>
                        </div>
                        <flux:button :href="route('courses.show', $course)" wire:navigate variant="primary" size="sm" class="mt-4 justify-center">{{ __('Start course') }}</flux:button>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Founding cohort --}}
    <section data-gallery-lightbox id="founding-cohort" class="scroll-mt-24 border-y border-zinc-200 bg-zinc-950 py-20 dark:border-zinc-800">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-300">{{ __('Founding cohort') }}</p>
            <h2 data-split class="mt-4 text-3xl font-semibold tracking-tight text-white">{{ __('The students who brought this initiative') }}</h2>
            <p class="mt-3 max-w-2xl text-zinc-300">{{ $founding['credit'] ?? '' }}</p>

            <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($founding['people'] ?? [] as $person)
                    <article data-gallery-card data-tilt class="overflow-hidden rounded-3xl border border-white/10 bg-zinc-900">
                        @if (! empty($person['photo']))<img src="{{ $person['photo'] }}" alt="{{ $person['name'] }}" class="aspect-[4/5] w-full object-cover" loading="lazy" />@else<div class="grid aspect-[4/5] w-full place-items-center bg-gradient-to-br from-emerald-900 to-zinc-900 text-6xl font-black text-lime-300" aria-hidden="true">{{ Str::substr($person['name'], 0, 1) }}</div>@endif
                        <div class="p-6">
                            <h3 class="font-semibold text-white">{{ $person['name'] }}</h3>
                            <p class="mt-1 text-sm text-brand-300">{{ $person['role'] }}</p>
                            <p class="mt-3 text-sm leading-6 text-zinc-400">{{ $person['bio'] }}</p>
                            @if (! empty($person['email']))
                                <a href="mailto:{{ $person['email'] }}" class="mt-4 inline-block text-sm font-medium text-brand-300 hover:underline">{{ $person['email'] }}</a>
                            @endif
                        </div>
                    </article>
                @endforeach

                @foreach ($founding['products'] ?? [] as $product)
                    <article data-gallery-card data-tilt class="overflow-hidden rounded-3xl border border-brand-500/30 bg-zinc-900">
                        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="aspect-[4/5] w-full object-cover" loading="lazy" />
                        <div class="p-6">
                            <p class="text-xs font-semibold uppercase tracking-wider text-brand-300">{{ __('Product') }}</p>
                            <h3 class="mt-2 font-semibold text-white">{{ $product['name'] }}</h3>
                            <p class="mt-2 text-sm leading-6 text-zinc-400">{{ $product['summary'] }}</p>
                            <p class="mt-3 text-xs text-zinc-500">{{ $product['builders'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8 grid grid-cols-1 gap-3 min-[420px]:grid-cols-2 sm:grid-cols-3 lg:grid-cols-5">
                @foreach (array_slice($founding['gallery'] ?? [], 0, 10) as $photo)
                    <figure data-gallery-item class="overflow-hidden rounded-2xl border border-white/10 bg-zinc-900">
                        <img src="{{ $photo['image'] }}" alt="{{ $photo['caption'] }}" class="aspect-[3/4] w-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
                        <figcaption class="px-3 py-2 text-[11px] leading-4 text-zinc-400">{{ $photo['caption'] }}</figcaption>
                    </figure>
                @endforeach
            </div>

            @if (! empty($founding['video']))
                <figure class="mx-auto mt-10 max-w-sm overflow-hidden rounded-3xl border border-white/10 bg-zinc-900">
                    <video controls preload="metadata" playsinline poster="{{ $founding['video']['poster'] }}" class="aspect-[9/16] w-full object-cover">
                        <source src="{{ $founding['video']['src'] }}" type="video/mp4">
                    </video>
                    <figcaption class="px-4 py-3 text-sm text-zinc-300">{{ $founding['video']['caption'] }}</figcaption>
                </figure>
            @endif

            <div class="mt-10 text-center">
                <flux:button :href="route('founding.index')" wire:navigate variant="primary">{{ __('Full founding story') }}</flux:button>
            </div>
        </div>
    </section>

    {{-- Community + insights --}}
    <section class="mx-auto grid w-full max-w-7xl gap-12 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8">
        <div>
            <flux:heading size="xl">{{ __('Happening in the community') }}</flux:heading>
            @if ($communityPosts->isEmpty())
                <flux:callout icon="chat-bubble-left-ellipsis" class="mt-6">{{ __('Be the first to post. Your question might help the whole cohort.') }}</flux:callout>
            @else
                <div class="mt-6 space-y-4">
                    @foreach ($communityPosts as $post)
                        <article data-tilt class="premium-card p-5">
                            <a href="{{ route('community.show', $post) }}" wire:navigate class="line-clamp-3 text-sm leading-6 hover:text-brand-600 dark:hover:text-brand-400">{{ $post->body }}</a>
                            <p class="mt-3 text-xs text-zinc-500">{{ $post->authorName() }} · {{ $post->created_at->diffForHumans() }}</p>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
        <div>
            <flux:heading size="xl">{{ __('Recent insights') }}</flux:heading>
            @if ($latestPosts->isEmpty())
                <flux:callout icon="book-open" class="mt-6">{{ __('New insights are being written.') }}</flux:callout>
            @else
                <div class="mt-6 space-y-4">
                    @foreach ($latestPosts as $post)
                        <article data-tilt class="premium-card p-5">
                            <a href="{{ route('blog.show', $post) }}" wire:navigate class="font-semibold hover:text-brand-600 dark:hover:text-brand-400">{{ $post->title }}</a>
                            <p class="mt-2 line-clamp-2 text-sm text-zinc-600 dark:text-zinc-400">{{ $post->excerpt ?? Str::limit(strip_tags($post->body), 120) }}</p>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @guest
        <section class="mx-auto w-full max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-[2rem] border border-brand-200 bg-gradient-to-br from-brand-50 via-white to-cyan-50 px-8 py-14 text-center dark:border-brand-900 dark:from-brand-950/50 dark:via-zinc-900 dark:to-zinc-900">
                <flux:heading size="2xl">{{ __('Start your internship the right way') }}</flux:heading>
                <flux:text class="mx-auto mt-3 block max-w-xl">{{ __('Create a free account, take your first course, and apply for intern access when you are ready.') }}</flux:text>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    <flux:button :href="route('register')" wire:navigate variant="primary" data-test="register-cta">{{ __('Create a free account') }}</flux:button>
                    <flux:button :href="route('login')" wire:navigate variant="ghost">{{ __('I already have an account') }}</flux:button>
                </div>
            </div>
        </section>
    @endguest
</x-layouts::public>
