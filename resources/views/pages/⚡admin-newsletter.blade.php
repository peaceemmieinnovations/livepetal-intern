<?php
use App\Jobs\SendNewsletterCampaign;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use Livewire\Component;

new class extends Component {
    public string $subject = '';
    public string $preheader = '';
    public string $heading = '';
    public string $body = '';
    public string $ctaLabel = 'Explore courses';
    public string $ctaUrl = '';

    public function createDraft(): void
    {
        $this->authorize('approve-members');
        $validated = $this->validate([
            'subject' => ['required','string','max:160'], 'preheader' => ['nullable','string','max:180'],
            'heading' => ['required','string','max:160'], 'body' => ['required','string','max:20000'],
            'ctaLabel' => ['nullable','string','max:60'], 'ctaUrl' => ['nullable','url','max:500'],
        ]);
        NewsletterCampaign::query()->create([
            'created_by' => auth()->id(), 'subject' => $validated['subject'],
            'preheader' => $validated['preheader'] ?: null, 'heading' => $validated['heading'],
            'body' => $validated['body'], 'cta_label' => $validated['ctaLabel'] ?: null,
            'cta_url' => $validated['ctaUrl'] ?: route('courses.index'),
            'status' => NewsletterCampaign::STATUS_DRAFT,
        ]);
        $this->reset(['subject','preheader','heading','body']);
        $this->dispatch('toast-show', heading: __('Newsletter draft saved'), variant: 'success');
    }

    public function queueCampaign(int $campaignId): void
    {
        $this->authorize('approve-members');
        $campaign = NewsletterCampaign::query()->findOrFail($campaignId);
        abort_unless($campaign->status === NewsletterCampaign::STATUS_DRAFT, 422);
        $campaign->forceFill(['status' => NewsletterCampaign::STATUS_QUEUED, 'queued_at' => now()])->save();
        SendNewsletterCampaign::dispatch($campaign->id);
        $this->dispatch('toast-show', heading: __('Campaign queued'), text: __('Subscribed readers only; unsubscribes are honoured.'), variant: 'success');
    }

    public function render()
    {
        return $this->view([
            'campaigns' => NewsletterCampaign::query()->latest()->limit(20)->get(),
            'subscriberCount' => NewsletterSubscriber::query()->subscribed()->count(),
            'unsubscribedCount' => NewsletterSubscriber::query()->where('status', NewsletterSubscriber::STATUS_UNSUBSCRIBED)->count(),
        ])->layout('layouts::app')->title(__('Newsletter'));
    }
};
?>

<div class="flex w-full flex-1 flex-col gap-8">
    <header><flux:heading size="2xl">{{ __('Newsletter & automations') }}</flux:heading>
    <flux:text class="mt-1 block">{{ __('Draft campaigns, queue sends to subscribed readers, and honour every unsubscribe.') }}</flux:text></header>
    <section class="grid gap-4 sm:grid-cols-3">
        <div class="premium-card p-6"><p class="text-3xl font-extrabold">{{ $subscriberCount }}</p><p class="text-sm text-zinc-500">{{ __('Subscribed') }}</p></div>
        <div class="premium-card p-6"><p class="text-3xl font-extrabold">{{ $unsubscribedCount }}</p><p class="text-sm text-zinc-500">{{ __('Unsubscribed') }}</p></div>
        <div class="premium-card p-6"><p class="text-sm font-bold">hello@livepetalintern.com.ng</p><p class="text-sm text-zinc-500">{{ __('From') }} · {{ __('Reply-to') }} support@livepetalintern.com.ng</p></div>
    </section>
    <form wire:submit="createDraft" class="premium-card space-y-4 p-6">
        <flux:heading size="lg">{{ __('New campaign draft') }}</flux:heading>
        <flux:input wire:model="subject" :label="__('Subject')" required />
        <flux:input wire:model="preheader" :label="__('Preheader')" />
        <flux:input wire:model="heading" :label="__('Heading')" required />
        <flux:textarea wire:model="body" :label="__('Body')" rows="8" required />
        <div class="grid gap-4 sm:grid-cols-2"><flux:input wire:model="ctaLabel" :label="__('Button label')" /><flux:input wire:model="ctaUrl" :label="__('Button URL')" placeholder="https://livepetalintern.com.ng/courses" /></div>
        <flux:button type="submit" variant="primary">{{ __('Save draft') }}</flux:button>
    </form>
    <section class="premium-card p-6"><flux:heading size="lg">{{ __('Campaigns') }}</flux:heading>
        <ul class="mt-4 divide-y divide-zinc-100 dark:divide-zinc-800">
        @forelse($campaigns as $campaign)
            <li class="flex flex-wrap items-center justify-between gap-3 py-4 text-sm">
                <span><strong>{{ $campaign->subject }}</strong><span class="block text-zinc-500">{{ ucfirst($campaign->status) }} · {{ $campaign->sent_count }}/{{ $campaign->recipients_count }} {{ __('queued') }} · {{ $campaign->failed_count }} {{ __('failed') }}</span></span>
                @if($campaign->status === 'draft')<flux:button wire:click="queueCampaign({{ $campaign->id }})" size="sm" variant="primary">{{ __('Queue send') }}</flux:button>@endif
            </li>
        @empty<li class="py-3 text-sm text-zinc-500">{{ __('No campaigns yet.') }}</li>@endforelse
        </ul></section>
</div>
