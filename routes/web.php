<?php

use App\Http\Controllers\CertificateController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ReportDownloadController;
use App\Http\Controllers\ShowcaseController;
use App\Http\Controllers\ReportPrintController;
use App\Http\Controllers\SlidesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('auth/google', [GoogleAuthController::class, 'redirect'])->middleware('guest')->name('auth.google');
Route::get('auth/google/callback', [GoogleAuthController::class, 'callback'])->middleware('guest')->name('auth.google.callback');

Route::livewire('courses', 'pages::courses-index')->name('courses.index');
Route::livewire('courses/{course}', 'pages::courses-show')->name('courses.show');
Route::livewire('courses/{course}/quiz', 'pages::course-quiz')->middleware('auth')->name('courses.quiz');

Route::get('certificates/{uuid}/verify', [CertificateController::class, 'verify'])
    ->name('certificates.verify');
Route::get('certificates/{uuid}/download', [CertificateController::class, 'download'])
    ->middleware('auth')
    ->name('certificates.download');

Route::livewire('community', 'pages::community-index')->name('community.index');
Route::livewire('community/create', 'pages::community-create')->middleware('auth')->name('community.create');
Route::livewire('community/{post}', 'pages::community-show')->name('community.show');

Route::livewire('blog', 'pages::blog-index')->name('blog.index');
Route::livewire('blog/{post}', 'pages::blog-show')->name('blog.show');

Route::livewire('students/{username}', 'pages::public-portfolio')->name('students.show');
Route::livewire('students/{username}', 'pages::public-portfolio')->name('public.students.show');

Route::get('products', [ShowcaseController::class, 'products'])->name('products.index');
Route::get('products/{product}', [ShowcaseController::class, 'product'])->name('products.show');
Route::redirect('insights', '/blog', 302)->name('insights.index');
Route::get('reports', fn () => auth()->check() ? redirect()->route(auth()->user()->role->value === 'student' ? 'student.reports.index' : 'dashboard') : redirect()->route('login'))->name('reports.index');
Route::get('stories', [ShowcaseController::class, 'stories'])->name('stories.index');
Route::get('opportunities', [ShowcaseController::class, 'opportunities'])->name('opportunities.index');
Route::view('services', 'marketing.services')->name('services.index');
Route::get('hire', [ShowcaseController::class, 'hire'])->name('hire');
Route::view('founding-cohort', 'marketing.founding')->name('founding.index');
Route::view('privacy', 'marketing.privacy')->name('privacy');
Route::view('terms', 'marketing.terms')->name('terms');

Route::post('newsletter/subscribe', [NewsletterController::class, 'subscribe'])
    ->middleware('throttle:10,1')->name('newsletter.subscribe');
Route::get('newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])
    ->name('newsletter.unsubscribe');
Route::post('newsletter/unsubscribe/{token}', [NewsletterController::class, 'confirmUnsubscribe'])
    ->name('newsletter.unsubscribe.confirm');
Route::post('settings/email-preferences', [NewsletterController::class, 'updatePreferences'])
    ->middleware('auth')->name('settings.email-preferences');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function (Request $request) {
        return redirect()->route($request->user()->dashboardRouteName());
    })->name('dashboard');

    Route::livewire('member', 'pages::member-dashboard')
        ->middleware('role:member')
        ->name('member.dashboard');

    Route::get('reports/{report}/print', ReportPrintController::class)->name('reports.print');
    Route::get('student/reports/download/{format}', ReportDownloadController::class)
        ->middleware(['role:student', 'intern'])
        ->whereIn('format', ['pdf', 'docx', 'pptx'])
        ->name('student.reports.download');

    Route::get('student/slides/download', SlidesController::class)
        ->middleware(['role:student', 'intern'])
        ->name('student.slides.download');

    Route::livewire('student', 'pages::student-dashboard')
        ->middleware(['role:student', 'intern'])
        ->name('student.dashboard');

    Route::livewire('student/plan', 'pages::student-plan')
        ->middleware(['role:student', 'intern'])
        ->name('student.plan');

    Route::livewire('student/activities', 'pages::student-activities')
        ->middleware(['role:student', 'intern'])
        ->name('student.activities.index');

    Route::livewire('student/projects', 'pages::student-projects')
        ->middleware(['role:student', 'intern'])
        ->name('student.projects.index');

    Route::livewire('student/skills', 'pages::student-skills')
        ->middleware(['role:student', 'intern'])
        ->name('student.skills');

    Route::livewire('student/stories', 'pages::student-stories')
        ->middleware(['role:student', 'intern'])
        ->name('student.stories');

    Route::livewire('student/portfolio', 'pages::student-portfolio')
        ->middleware(['role:student', 'intern'])
        ->name('student.portfolio');

    Route::livewire('student/weekly-summaries', 'pages::student-weekly')
        ->middleware(['role:student', 'intern'])
        ->name('student.weekly');

    Route::livewire('student/reports', 'pages::student-reports')
        ->middleware(['role:student', 'intern'])
        ->name('student.reports.index');

    Route::livewire('supervisor', 'pages::supervisor-dashboard')
        ->middleware(['role:supervisor', 'intern'])
        ->name('supervisor.dashboard');

    Route::livewire('supervisor/students', 'pages::supervisor-students')
        ->middleware(['role:supervisor', 'intern'])
        ->name('supervisor.students.index');

    Route::livewire('admin', 'pages::admin-dashboard')
        ->middleware('role:admin,super_admin')
        ->name('admin.dashboard');

    Route::livewire('admin/approvals', 'pages::admin-approvals')
        ->middleware('role:admin,super_admin')
        ->name('admin.approvals');

    Route::livewire('admin/manage', 'pages::admin-manage')
        ->middleware('role:admin,super_admin')
        ->name('admin.manage');

    Route::livewire('admin/newsletter', 'pages::admin-newsletter')
        ->middleware('role:admin,super_admin')
        ->name('admin.newsletter');
});

require __DIR__.'/settings.php';
