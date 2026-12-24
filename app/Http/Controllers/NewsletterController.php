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

        // The footer form is public, so anyone can type anyone's address.
        // It must therefore never overwrite an existing subscriber's name
        // or account link, and must only link the signed-in account when
        // the address being subscribed is that account's own address.
        $isOwnAddress = $request->user() !== null
            && Str::lower($request->user()->email) === $email;

        $subscriber = NewsletterSubscriber::query()->firstOrNew(['email' => $email]);

        // A public form must not undo someone else's unsubscribe: only the
        // signed-in owner of the address can reactivate it here. Reply with
        // the same generic message either way (no address enumeration).
        if ($subscriber->exists
            && $subscriber->status === NewsletterSubscriber::STATUS_UNSUBSCRIBED
            && ! $isOwnAddress) {
            return back()->with('newsletter-status', 'You are subscribed. Welcome to LivePetal Intern updates.');
        }

        if (! $subscriber->exists) {
            $subscriber->name = $validated['name'] ?? ($isOwnAddress ? $request->user()->name : null);
            $subscriber->source = 'website-footer';
        } elseif (blank($subscriber->name) && filled($validated['name'] ?? null)) {
            $subscriber->name = $validated['name'];
        }

        if ($isOwnAddress) {
            $subscriber->user_id = $request->user()->id;
        }

        $subscriber->status = NewsletterSubscriber::STATUS_SUBSCRIBED;
        $subscriber->subscribed_at = now();
        $subscriber->unsubscribed_at = null;
        $subscriber->save();

        if ($isOwnAddress) {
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

        $preferences = array_merge([
            'course_updates' => false, 'quiz_results' => false, 'certificates' => false,
            'weekly_digest' => false, 'newsletter' => false,
        ], $validated);
        EmailPreference::forUser($request->user())->update($preferences);
        self::syncSubscriber($request->user(), (bool) $preferences['newsletter']);

        return back()->with('status', 'email-preferences-updated');
    }

    /** Keep the subscriber row in step with the account preference. */
    public static function syncSubscriber(\App\Models\User $user, bool $subscribed): void
    {
        $subscriber = NewsletterSubscriber::query()
            ->where('user_id', $user->id)
            ->orWhere('email', Str::lower($user->email))
            ->first();

        if ($subscriber === null) {
            if ($subscribed) {
                NewsletterSubscriber::query()->create([
                    'user_id' => $user->id, 'name' => $user->name,
                    'email' => Str::lower($user->email), 'source' => 'account-settings',
                    'status' => NewsletterSubscriber::STATUS_SUBSCRIBED, 'subscribed_at' => now(),
                ]);
            }

            return;
        }

        $subscriber->forceFill($subscribed
            ? ['user_id' => $user->id, 'status' => NewsletterSubscriber::STATUS_SUBSCRIBED, 'subscribed_at' => now(), 'unsubscribed_at' => null]
            : ['status' => NewsletterSubscriber::STATUS_UNSUBSCRIBED, 'unsubscribed_at' => now()])->save();
    }
}
