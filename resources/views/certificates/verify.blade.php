<x-layouts::public :title="__('Certificate verification')">
    <section class="mx-auto w-full max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="premium-card p-8 text-center sm:p-12">
            <p class="eyebrow">{{ __('LivePetal Intern') }}</p>
            <h1 class="mt-4 text-3xl font-semibold tracking-tight">{{ __('Certificate verified') }}</h1>
            <p class="mt-6 text-lg">{{ $certificate->recipient_name }}</p>
            <p class="mt-2 text-zinc-500 dark:text-zinc-400">
                {{ __('completed') }} <span class="font-medium text-zinc-800 dark:text-zinc-100">{{ $certificate->course?->title }}</span>
            </p>
            <dl class="mx-auto mt-8 grid max-w-md gap-3 text-left text-sm">
                <div class="flex justify-between gap-4"><dt class="text-zinc-500">{{ __('Serial') }}</dt><dd class="font-mono">{{ $certificate->serial_number }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-zinc-500">{{ __('Issued') }}</dt><dd>{{ $certificate->issued_at?->format('d M Y') }}</dd></div>
            </dl>
            @auth
                @if (auth()->id() === $certificate->user_id)
                    <flux:button :href="route('certificates.download', $certificate->uuid)" variant="primary" class="mt-8">
                        {{ __('Download certificate PDF') }}
                    </flux:button>
                @endif
            @endauth
        </div>
    </section>
</x-layouts::public>
