<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile->user?->name }} — LivePetal Intern presentation</title>
    <style>
        body { margin: 0; font-family: system-ui, sans-serif; background: #022c22; color: #fff; }
        .slide { min-height: 100vh; display: flex; flex-direction: column; justify-content: center; padding: 8vh 10vw; box-sizing: border-box; page-break-after: always; }
        .eyebrow { color: #6ee7b7; letter-spacing: .25em; text-transform: uppercase; font-size: 13px; }
        h1 { font-size: clamp(40px, 7vw, 84px); margin: 16px 0; }
        h2 { font-size: clamp(30px, 5vw, 56px); margin: 12px 0; }
        p, li { font-size: clamp(17px, 2.4vw, 24px); line-height: 1.55; color: #d1fae5; }
        @media print { .slide { min-height: auto; height: 100vh; } }
    </style>
</head>
<body>
    <section class="slide">
        <p class="eyebrow">LivePetal Intern · SIWES presentation</p>
        <h1>{{ $profile->user?->name }}</h1>
        <p>{{ $profile->programme?->name }} @if($profile->institution) · {{ $profile->institution->name }} @endif</p>
        <p>{{ $profile->cohort?->name }}</p>
    </section>

    <section class="slide">
        <p class="eyebrow">Overview</p>
        <h2>What I did, honestly documented</h2>
        <ul>
            <li>{{ $activities->count() }} recorded activities</li>
            <li>{{ $projects->count() }} projects</li>
            <li>Daily records compiled from LivePetal Intern</li>
        </ul>
    </section>

    @foreach ($projects as $project)
        <section class="slide">
            <p class="eyebrow">Project</p>
            <h2>{{ $project->name }}</h2>
            <p>{{ $project->description }}</p>
            @if ($project->technologies)
                <p>{{ implode(' · ', $project->technologies) }}</p>
            @endif
        </section>
    @endforeach

    @foreach ($activities->chunk(5) as $chunk)
        <section class="slide">
            <p class="eyebrow">Activity record</p>
            <h2>Work log</h2>
            <ul>
                @foreach ($chunk as $activity)
                    <li><strong>{{ $activity->activity_date?->format('d M Y') }}</strong> — {{ $activity->title }}</li>
                @endforeach
            </ul>
        </section>
    @endforeach

    <section class="slide">
        <p class="eyebrow">Thank you</p>
        <h2>Learn it. Build it. Prove it.</h2>
        <p>LivePetal Intern — initiated by the founding LivePetal IT cohort, built with PEl.</p>
    </section>
</body>
</html>
