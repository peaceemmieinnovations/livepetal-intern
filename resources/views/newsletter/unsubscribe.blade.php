<x-layouts::public title="Unsubscribe">
<div class="mx-auto max-w-xl px-4 py-20 text-center">
<h1 class="text-4xl font-extrabold">Unsubscribe?</h1>
<p class="mt-4 text-zinc-400">Stop LivePetal Intern newsletter emails to {{ $subscriber->email }}. Account, course and certificate emails you requested may still be sent.</p>
<form method="POST" action="{{ route('newsletter.unsubscribe.confirm', $subscriber->token) }}" class="mt-8">@csrf
<button class="rounded-full bg-brand-600 px-6 py-3 font-bold text-white">Yes, unsubscribe me</button></form>
</div></x-layouts::public>
