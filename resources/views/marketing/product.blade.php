<x-layouts::public :title="__($foundingProduct['name'] ?? $project->name)">
    <section class="mx-auto w-full max-w-5xl px-4 py-20 sm:px-6 lg:px-8">
        <a href="{{ route('products.index') }}" wire:navigate class="text-sm font-semibold text-brand-600 dark:text-brand-400">← {{ __('All products') }}</a>

        @if ($foundingProduct)
            <p class="mt-8 text-sm font-bold uppercase tracking-[.2em] text-brand-600">{{ __('Founding cohort product') }}</p>
            <h1 class="mt-4 text-4xl font-bold sm:text-6xl">{{ $foundingProduct['name'] }}</h1>
            <img src="{{ $foundingProduct['image'] }}" alt="{{ $foundingProduct['name'] }}" class="mt-10 aspect-[16/9] w-full rounded-3xl object-cover">
            <p class="mt-8 max-w-3xl text-lg leading-8 text-zinc-600 dark:text-zinc-300">{{ $foundingProduct['summary'] }}</p>
            <p class="mt-4 text-sm text-zinc-500">{{ __('Built by') }}: {{ $foundingProduct['builders'] }}</p>
            @if (! empty($foundingProduct['url']))
                <a href="{{ $foundingProduct['url'] }}" target="_blank" rel="noopener" class="mt-8 inline-block rounded-xl bg-brand-600 px-5 py-3 font-semibold text-white">{{ __('View product') }} →</a>
            @endif
        @else
            <p class="mt-8 text-sm font-bold uppercase tracking-[.2em] text-brand-600">{{ __('Verified student project') }}</p>
            <h1 class="mt-4 text-4xl font-bold sm:text-6xl">{{ $project->name }}</h1>
            <p class="mt-4 text-sm text-zinc-500">{{ __('By') }} {{ $project->studentProfile?->user?->name }}</p>
            <p class="mt-8 max-w-3xl text-lg leading-8 text-zinc-600 dark:text-zinc-300">{{ $project->description }}</p>
            @if ($project->problem)
                <h2 class="mt-10 text-2xl font-bold">{{ __('Problem') }}</h2>
                <p class="mt-3 leading-7 text-zinc-600 dark:text-zinc-300">{{ $project->problem }}</p>
            @endif
            @if ($project->solution)
                <h2 class="mt-10 text-2xl font-bold">{{ __('Solution') }}</h2>
                <p class="mt-3 leading-7 text-zinc-600 dark:text-zinc-300">{{ $project->solution }}</p>
            @endif
            @if ($project->skills->isNotEmpty())
                <div class="mt-8 flex flex-wrap gap-2">
                    @foreach ($project->skills as $skill)
                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-900 dark:bg-emerald-900 dark:text-emerald-100">{{ $skill->name }}</span>
                    @endforeach
                </div>
            @endif
            <div class="mt-10 flex flex-wrap gap-3">
                @if ($project->live_url)
                    <a href="{{ $project->live_url }}" target="_blank" rel="noopener" class="rounded-xl bg-brand-600 px-5 py-3 font-semibold text-white">{{ __('View live product') }} →</a>
                @endif
                @if ($project->repository_url)
                    <a href="{{ $project->repository_url }}" target="_blank" rel="noopener" class="rounded-xl border px-5 py-3 font-semibold">{{ __('Repository') }}</a>
                @endif
                @if ($project->studentProfile?->user?->username)
                    <a href="{{ route('students.show', $project->studentProfile->user->username) }}" wire:navigate class="rounded-xl border px-5 py-3 font-semibold">{{ __('Builder portfolio') }}</a>
                @endif
            </div>
        @endif
    </section>
</x-layouts::public>
