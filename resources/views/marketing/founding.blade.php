<x-layouts::public :title="__('Founding cohort')">
    @php $founding = config('founding'); @endphp
    <section data-gallery-lightbox data-motion-hero class="relative isolate overflow-hidden bg-zinc-950">
        <div class="hero-grid absolute inset-0 opacity-30" aria-hidden="true"></div>
        <div class="relative mx-auto w-full max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-300">{{ __('Founding cohort') }}</p>
            <h1 data-hero-title class="mt-5 max-w-3xl text-4xl font-semibold tracking-tight text-white sm:text-5xl">{{ __('Built by the students who lived it.') }}</h1>
            <p data-hero-copy class="mt-6 max-w-2xl text-lg leading-8 text-zinc-300">
                {{ __('LivePetal Intern was initiated by the founding LivePetal IT cohort for the students coming after them, and built with PEl. These are their faces, their teaching moments and their products.') }}
            </p>
            <img data-hero-figure data-parallax-img src="/images/founding/group-2.svg" alt="{{ __('Founding cohort group photo') }}" class="mt-12 aspect-[16/9] w-full rounded-[2rem] border border-white/10 object-cover" />
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($founding['people'] ?? [] as $person)
                <article data-gallery-card data-tilt class="premium-card overflow-hidden">
                    @if (! empty($person['photo']))<img src="{{ $person['photo'] }}" alt="{{ $person['name'] }}" class="aspect-[4/5] w-full object-cover" loading="lazy" />@else<div class="grid aspect-[4/5] w-full place-items-center bg-gradient-to-br from-emerald-900 to-zinc-900 text-6xl font-black text-lime-300" aria-hidden="true">{{ Str::substr($person['name'], 0, 1) }}</div>@endif
                    <div class="p-6">
                        <h2 class="font-semibold">{{ $person['name'] }}</h2>
                        <p class="mt-1 text-sm text-brand-600 dark:text-brand-400">{{ $person['role'] }}</p>
                        <p class="mt-3 text-sm leading-6 text-zinc-600 dark:text-zinc-400">{{ $person['bio'] }}</p>
                        @if (! empty($person['email']))
                            <a href="mailto:{{ $person['email'] }}" class="mt-4 inline-block text-sm font-medium text-brand-600 hover:underline dark:text-brand-400">{{ $person['email'] }}</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <flux:heading size="2xl" class="mt-16">{{ __('Cohort moments') }}</flux:heading>
        <div class="mt-8 grid grid-cols-1 gap-4 min-[420px]:grid-cols-2 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($founding['gallery'] ?? [] as $photo)
                <figure data-gallery-item class="premium-card overflow-hidden">
                    <img src="{{ $photo['image'] }}" alt="{{ $photo['caption'] }}" class="aspect-[3/4] w-full object-cover" loading="lazy" />
                    <figcaption class="px-4 py-3 text-xs text-zinc-500 dark:text-zinc-400">{{ $photo['caption'] }}</figcaption>
                </figure>
            @endforeach
        </div>

        @if (! empty($founding['products']))
            <flux:heading size="2xl" class="mt-16">{{ __('Products they presented') }}</flux:heading>
            <div class="mt-8 grid gap-6 sm:grid-cols-2">
                @foreach ($founding['products'] as $product)
                    <article data-gallery-card data-tilt class="premium-card overflow-hidden">
                        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="aspect-[4/3] w-full object-cover" loading="lazy" />
                        <div class="p-6">
                            <h3 class="font-semibold">{{ $product['name'] }}</h3>
                            <p class="mt-2 text-sm leading-6 text-zinc-600 dark:text-zinc-400">{{ $product['summary'] }}</p>
                            <p class="mt-3 text-xs text-zinc-500">{{ $product['builders'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts::public>
