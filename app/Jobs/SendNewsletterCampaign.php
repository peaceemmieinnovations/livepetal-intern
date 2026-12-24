<?php
namespace App\Jobs;
use App\Mail\BrandedTemplateMail;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendNewsletterCampaign implements ShouldQueue
{
    use Queueable;
    public function __construct(public int $campaignId) {}
    public function handle(): void
    {
        $campaign = NewsletterCampaign::query()->findOrFail($this->campaignId);
        if ($campaign->status === NewsletterCampaign::STATUS_SENT) return;
        $campaign->forceFill(['status' => NewsletterCampaign::STATUS_SENDING])->save();
        $sent = 0; $failed = 0; $recipients = 0;
        NewsletterSubscriber::query()->subscribed()->whereDoesntHave('user.emailPreference', fn ($q) => $q->where('newsletter', false))->chunkById(200, function ($subscribers) use ($campaign, &$sent, &$failed, &$recipients): void {
            foreach ($subscribers as $subscriber) {
                $recipients++;
                $delivery = $campaign->deliveries()->firstOrCreate(
                    ['newsletter_subscriber_id' => $subscriber->id], ['status' => 'queued']);
                if (! $delivery->wasRecentlyCreated && in_array($delivery->status, ['sent', 'queued'], true)) { $sent++; continue; }
                try {
                    Mail::to($subscriber->email)->queue(new BrandedTemplateMail('newsletter', $campaign->subject, [
                        'name' => $subscriber->name, 'heading' => $campaign->heading, 'body' => $campaign->body,
                        'intro' => $campaign->preheader ?: 'Courses, cohort stories and practical IT growth.',
                        'preheader' => $campaign->preheader, 'actionUrl' => $campaign->cta_url,
                        'actionLabel' => $campaign->cta_label ?: 'Open LivePetal Intern',
                        'unsubscribeUrl' => $subscriber->unsubscribeUrl(),
                    ]));
                    // Mail is queued, not yet sent: record 'queued' honestly.
                    $delivery->forceFill(['status' => 'queued', 'sent_at' => null, 'error' => null])->save();
                    $sent++;
                } catch (Throwable $e) {
                    $delivery->forceFill(['status' => 'failed', 'error' => $e->getMessage()])->save();
                    $failed++;
                }
            }
        });
        $campaign->forceFill([
            'status' => $failed > 0 && $sent === 0 ? NewsletterCampaign::STATUS_FAILED : NewsletterCampaign::STATUS_SENT,
            'sent_at' => now(), 'recipients_count' => $recipients, 'sent_count' => $sent, 'failed_count' => $failed,
        ])->save();
    }
}
