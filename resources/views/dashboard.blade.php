<x-layouts::app :title="__('Dashboard')">
    <div class="flex w-full flex-1 flex-col gap-6">
        <header>
            <flux:heading size="2xl">{{ __('Welcome back, :name', ['name' => auth()->user()->name]) }}</flux:heading>
            <flux:text class="mt-1 block">{{ __('Your LivePetal Intern workspace.') }}</flux:text>
        </header>
        <div class="grid gap-4 md:grid-cols-3">
            <a href="{{ route(auth()->user()->dashboardRouteName()) }}" wire:navigate class="premium-card p-6 font-semibold">{{ __('Open my dashboard') }} →</a>
            <a href="{{ route('courses.index') }}" wire:navigate class="premium-card p-6 font-semibold">{{ __('Browse courses') }} →</a>
            <a href="{{ route('community.index') }}" wire:navigate class="premium-card p-6 font-semibold">{{ __('Community') }} →</a>
        </div>
    </div>
</x-layouts::app>
