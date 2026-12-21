<?php
namespace App\Http\Controllers;
use App\Models\EmailPreference;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsletterController extends Controller
{
    public function subscribe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
        ]);
        $email = Str::lower(trim($validated['email']));
        NewsletterSubscriber::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $validated['name'] ?? $request->user()?->name,
                'user_id' => $request->user()?->id,
                'status' => NewsletterSubscriber::STATUS_SUBSCRIBED,
                'source' => 'website-footer',
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
            ],
        );
        if ($request->user()) {
            EmailPreference::forUser($request->user())->update(['newsletter' => true]);
        }
        return back()->with('newsletter-status', 'You are subscribed. Welcome to LivePetal Intern updates.');
    }

    public function unsubscribe(string $token): View
    {
        $subscriber = NewsletterSubscriber::query()->where('token', $token)->firstOrFail();
        return view('newsletter.unsubscribe', compact('subscriber'));
    }

    public function confirmUnsubscribe(string $token): RedirectResponse
    {
        $subscriber = NewsletterSubscriber::query()->where('token', $token)->firstOrFail();
        $subscriber->unsubscribe();
        if ($subscriber->user) {
            EmailPreference::forUser($subscriber->user)->update(['newsletter' => false]);
        }
        return redirect()->route('home')->with('newsletter-status', 'You have been unsubscribed.');
    }

    public function updatePreferences(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_updates' => ['boolean'], 'quiz_results' => ['boolean'],
            'certificates' => ['boolean'], 'weekly_digest' => ['boolean'], 'newsletter' => ['boolean'],
        ]);
        EmailPreference::forUser($request->user())->update(array_merge([
            'course_updates' => false, 'quiz_results' => false, 'certificates' => false,
            'weekly_digest' => false, 'newsletter' => false,
        ], $validated));
        return back()->with('status', 'email-preferences-updated');
    }
}
