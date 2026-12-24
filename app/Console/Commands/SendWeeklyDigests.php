<?php
namespace App\Console\Commands;
use App\Models\User;
use App\Services\EmailAutomation;
use Illuminate\Console\Command;

class SendWeeklyDigests extends Command
{
    protected $signature = 'livepetal:weekly-digest {--dry-run}';
    protected $description = 'Queue opted-in weekly progress digests';
    public function handle(EmailAutomation $automation): int
    {
        $queued = 0;
        User::query()->active()->whereNotNull('email_verified_at')->chunkById(200, function ($users) use ($automation, &$queued): void {
            foreach ($users as $user) {
                $stats = [
                    'Courses' => $user->courseEnrollments()->count(),
                    'Activities' => $user->activities()->whereDate('activity_date', '>=', now()->subWeek())->count(),
                    'Certificates' => $user->courseCertificates()->count(),
                ];
                if (array_sum($stats) === 0) continue;
                if ($this->option('dry-run')) { $queued++; continue; }
                if ($automation->weeklyDigest($user, $stats)) $queued++;
            }
        });
        $this->info("Weekly digests queued: {$queued}");
        return self::SUCCESS;
    }
}
