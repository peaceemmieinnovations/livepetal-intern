<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

/**
 * Downloads a printable HTML slide deck compiled from the trainee's own
 * activity records and projects, for school IT/SIWES presentations.
 */
class SlidesController extends Controller
{
    public function __invoke(): Response
    {
        $profile = auth()->user()?->studentProfile;
        abort_unless($profile, 404);

        $activities = $profile->activities()
            ->whereIn('status', ['submitted', 'published'])
            ->orderBy('activity_date')
            ->limit(60)
            ->get();

        $projects = $profile->projects()
            ->orderByDesc('updated_at')
            ->limit(12)
            ->get();

        $html = view('slides.deck', [
            'profile' => $profile->load(['user', 'institution', 'programme', 'cohort']),
            'activities' => $activities,
            'projects' => $projects,
        ])->render();

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="livepetal-presentation-slides.html"',
        ]);
    }
}
