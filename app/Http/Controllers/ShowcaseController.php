<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Models\Opportunity;
use App\Models\Project;
use App\Models\StudentExperience;
use App\Models\StudentProfile;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Public showcase pages must never 500 during a partial deploy: when a
 * migration has not landed yet (missing table/column), render the honest
 * empty state instead of an error page.
 */
class ShowcaseController extends Controller
{
    public function products(Request $request): View
    {
        $term = trim((string) $request->query('q', ''));

        $founding = config('founding', []);
        if ($term !== '') {
            $founding['products'] = collect($founding['products'] ?? [])
                ->filter(fn (array $product): bool => Str::contains(
                    Str::lower(implode(' ', [$product['name'] ?? '', $product['summary'] ?? '', $product['builders'] ?? ''])),
                    Str::lower($term)
                ))
                ->values()
                ->all();
        }

        $projects = $this->emptyPaginator($request);
        if (Schema::hasTable('projects')) {
            $projects = Project::query()
                ->publicFacing()
                ->with(['studentProfile.user', 'skills', 'attachments'])
                ->when($term !== '', fn ($query) => $query->where(fn ($inner) => $inner
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhereHas('skills', fn ($skills) => $skills->where('name', 'like', "%{$term}%"))))
                ->latest('verified_at')
                ->paginate(12)
                ->withQueryString();
        }

        return view('marketing.products', ['projects' => $projects, 'founding' => $founding, 'q' => $term]);
    }

    public function product(string $product): View
    {
        $founding = collect(config('founding.products', []))
            ->first(fn (array $item): bool => Str::slug($item['name'] ?? '') === $product);

        if ($founding) {
            return view('marketing.product', ['foundingProduct' => $founding, 'project' => null]);
        }

        abort_unless(Schema::hasTable('projects'), 404);

        $project = Project::query()
            ->publicFacing()
            ->with(['studentProfile.user', 'skills', 'attachments'])
            ->where(fn ($query) => $query->where('slug', $product)->orWhere('id', $product))
            ->firstOrFail();

        return view('marketing.product', ['foundingProduct' => null, 'project' => $project]);
    }

    public function stories(): View
    {
        $stories = $this->emptyPaginator(request());

        if (Schema::hasTable('student_experiences')) {
            $stories = StudentExperience::published()
                ->with('studentProfile.user')
                ->latest('published_at')
                ->paginate(12);
        }

        return view('marketing.stories', ['stories' => $stories]);
    }

    public function hire(Request $request): View
    {
        $talent = $this->emptyPaginator($request);

        if (Schema::hasTable('student_profiles') && Schema::hasColumn('student_profiles', 'hire_available')) {
            $talent = StudentProfile::publicProfiles()
                ->where('hire_available', true)
                ->with(['user', 'skills.skill', 'projects' => fn ($query) => $query->publicFacing()])
                ->when($request->filled('q'), fn ($query) => $query->where(fn ($inner) => $inner
                    ->where('hire_headline', 'like', '%'.$request->q.'%')
                    ->orWhereHas('skills.skill', fn ($skills) => $skills->where('name', 'like', '%'.$request->q.'%'))))
                ->latest('approved_at')
                ->paginate(12)
                ->withQueryString();
        }

        return view('marketing.hire', [
            'talent' => $talent,
            'opportunities' => $this->openOpportunities(6),
            'jobs' => $this->acceptingJobs(6),
        ]);
    }

    public function opportunities(Request $request): View
    {
        $opportunities = $this->emptyPaginator($request);
        if (Schema::hasTable('opportunities')) {
            $opportunities = Opportunity::open()
                ->with('skills')
                ->when($request->filled('type'), fn ($query) => $query->where('type', $request->type))
                ->orderBy('deadline')
                ->paginate(12)
                ->withQueryString();
        }

        $jobs = $this->emptyPaginator($request, 'jobs');
        if (Schema::hasTable('job_postings') && Schema::hasColumn('job_postings', 'is_accepting_applications')) {
            $jobs = JobPosting::acceptingApplications()
                ->latest('published_at')
                ->paginate(12, ['*'], 'jobs');
        }

        return view('marketing.opportunities', ['opportunities' => $opportunities, 'jobs' => $jobs]);
    }

    private function openOpportunities(int $limit)
    {
        return Schema::hasTable('opportunities')
            ? Opportunity::open()->with('skills')->orderBy('deadline')->limit($limit)->get()
            : collect();
    }

    private function acceptingJobs(int $limit)
    {
        return Schema::hasTable('job_postings') && Schema::hasColumn('job_postings', 'is_accepting_applications')
            ? JobPosting::acceptingApplications()->latest('published_at')->limit($limit)->get()
            : collect();
    }

    private function emptyPaginator(Request $request, string $pageName = 'page'): LengthAwarePaginator
    {
        return new Paginator([], 0, 12, max(1, (int) $request->query($pageName, 1)), [
            'path' => $request->url(),
            'pageName' => $pageName,
            'query' => $request->query(),
        ]);
    }
}
