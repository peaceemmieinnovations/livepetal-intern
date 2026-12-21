<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\BlogPost;
use App\Models\CommunityPost;
use App\Models\Course;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredCourses = Course::query()
            ->published()
            ->with('skill')
            ->withCount(['modules as module_count' => fn ($query) => $query->where('is_published', true)])
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $latestPosts = BlogPost::query()
            ->published()
            ->with(['author', 'primaryCategory'])
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $communityPosts = CommunityPost::query()
            ->published()
            ->with('author')
            ->ranked()
            ->limit(3)
            ->get();

        // Honest stats only: a zero is never dressed up as proof.
        $stats = collect([
            ['label' => 'Free courses', 'value' => Course::query()->published()->count()],
            ['label' => 'Community posts', 'value' => CommunityPost::query()->published()->count()],
            ['label' => 'Insights', 'value' => BlogPost::query()->published()->count()],
            ['label' => 'Interns placed', 'value' => User::query()->where('role', UserRole::Student->value)->count()],
        ])->filter(fn (array $stat): bool => $stat['value'] > 0)->values()->all();

        return view('marketing.home', [
            'stats' => $stats,
            'featuredCourses' => $featuredCourses,
            'latestPosts' => $latestPosts,
            'communityPosts' => $communityPosts,
            'founding' => config('founding'),
        ]);
    }
}
