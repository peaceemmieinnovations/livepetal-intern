<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\Skill;
use App\Models\User;
use Database\Seeders\Courses\BeginnerTechCourse;
use Database\Seeders\Courses\CommunicationCourse;
use Database\Seeders\Courses\GitCourse;
use Database\Seeders\Courses\HtmlCssCourse;
use Database\Seeders\Courses\JavaScriptCourse;
use Database\Seeders\Courses\LaravelCourse;
use Database\Seeders\Courses\MySqlCourse;
use Database\Seeders\Courses\RestApiCourse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * The free LivePetal Academy catalogue: full beginner-to-pro lessons.
 *
 * Each course definition lives in Database\Seeders\Courses so a course can
 * be reviewed and committed on its own.
 *
 * Seeding is idempotent and safe to re-run on a live site:
 * - courses, lessons, the final quiz and its questions are upserted in
 *   place (lessons/questions matched by sort order), so row ids, learner
 *   completions, quiz attempts, enrolments and certificates survive;
 * - a video URL an admin set on a lesson is never overwritten — the
 *   catalogue video below only fills a lesson that has no video yet;
 * - only stale catalogue rows are pruned (lessons/questions past the end
 *   of the current curriculum, extra quizzes); courses outside the
 *   catalogue (admin-made courses) are left completely untouched;
 * - if a definition class is missing on the server (for example a deploy
 *   copy that missed database/seeders/Courses/), that one course is
 *   skipped with a warning instead of failing the whole seed run.
 */
class CourseSeeder extends Seeder
{
    /**
     * Catalogue definition classes, in display order.
     *
     * @var list<class-string>
     */
    private const DEFINITIONS = [
        BeginnerTechCourse::class,
        GitCourse::class,
        HtmlCssCourse::class,
        JavaScriptCourse::class,
        LaravelCourse::class,
        MySqlCourse::class,
        RestApiCourse::class,
        CommunicationCourse::class,
    ];

    /**
     * Watch-first video for the first lesson of each course, keyed by slug.
     *
     * The beginner intro is LivePetal's own file. The rest are free
     * freeCodeCamp.org courses shown through the standard YouTube embed
     * player (youtube-nocookie), credited in the lesson body — nothing is
     * copied or re-hosted. An admin-set lesson video always wins.
     *
     * @var array<string, array{url: string, title: string, credit: string}>
     */
    private const VIDEOS = [
        'start-here-tech-from-zero' => [
            'url' => '/videos/beginner-intro.mp4',
            'title' => 'LivePetal Intern beginner intro',
            'credit' => 'LivePetal Intern',
        ],
        'version-control-with-git-for-beginners' => [
            'url' => 'https://www.youtube.com/watch?v=mAFoROnOfHs',
            'title' => 'Git & GitHub Crash Course for Beginners',
            'credit' => 'freeCodeCamp.org on YouTube',
        ],
        'html-and-css-foundations' => [
            'url' => 'https://www.youtube.com/watch?v=a_iQb1lnAEQ',
            'title' => 'Learn HTML & CSS — Full Course for Beginners',
            'credit' => 'freeCodeCamp.org on YouTube',
        ],
        'javascript-essentials-for-the-web' => [
            'url' => 'https://www.youtube.com/watch?v=PkZNo7MFNFg',
            'title' => 'Learn JavaScript — Full Course for Beginners',
            'credit' => 'freeCodeCamp.org on YouTube',
        ],
        'laravel-fundamentals-from-route-to-database' => [
            'url' => 'https://www.youtube.com/watch?v=MG1kt_wiIz0',
            'title' => 'Learn Laravel by Building a Medium Clone',
            'credit' => 'freeCodeCamp.org on YouTube',
        ],
        'mysql-and-database-design' => [
            'url' => 'https://www.youtube.com/watch?v=HXV3zeQKqGY',
            'title' => 'SQL Tutorial — Full Database Course for Beginners (MySQL)',
            'credit' => 'freeCodeCamp.org on YouTube',
        ],
        'rest-api-design-and-consumption' => [
            'url' => 'https://www.youtube.com/watch?v=WXsD0ZgxjRw',
            'title' => 'APIs for Beginners — How to Use an API (Full Course)',
            'credit' => 'freeCodeCamp.org on YouTube',
        ],
        'communication-that-gets-your-work-approved' => [
            'url' => 'https://www.youtube.com/watch?v=vT5pcc30Ffw',
            'title' => 'Technical Writing Course for Beginners',
            'credit' => 'freeCodeCamp.org on YouTube',
        ],
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            $author = User::query()->where('role', 'super_admin')->first()
                ?? User::query()->where('role', 'admin')->first();

            foreach ($this->definitions() as $definition) {
                $this->seedCourse($definition, $author);
            }
        });
    }

    /**
     * Load every catalogue definition that is present on this server.
     *
     * @return list<array<string, mixed>>
     */
    private function definitions(): array
    {
        $definitions = [];

        foreach (self::DEFINITIONS as $class) {
            if (! class_exists($class) || ! method_exists($class, 'definition')) {
                $message = "CourseSeeder: skipping missing course definition {$class}. "
                    .'Copy the whole database/seeders/Courses/ directory to the server, then re-run this seeder.';
                Log::warning($message);
                $this->command?->warn($message);

                continue;
            }

            $definition = $class::definition();

            if (is_array($definition)) {
                $definitions[] = $definition;
            }
        }

        return $definitions;
    }

    /**
     * Upsert one catalogue course with its lessons and final quiz.
     *
     * @param  array<string, mixed>  $definition
     */
    private function seedCourse(array $definition, ?User $author): void
    {
        $title = (string) ($definition['title'] ?? '');

        if ($title === '') {
            return;
        }

        $slug = Str::slug($title);
        $skillName = (string) ($definition['skill'] ?? '');
        $skill = $skillName === '' ? null : Skill::query()->firstOrCreate(
            ['slug' => Str::slug($skillName)],
            [
                'name' => $skillName,
                'category' => 'General',
                'description' => "{$skillName} as applied in day-to-day engineering work at Livepetal.",
                'is_active' => true,
            ],
        );

        $modules = is_array($definition['modules'] ?? null) ? $definition['modules'] : [];
        $lessons = $this->lessons($modules, (bool) ($definition['beginner_scaffold'] ?? true), $title);
        $video = self::VIDEOS[$slug] ?? null;

        $course = Course::query()->firstOrNew(['slug' => $slug]);
        $course->fill([
            'title' => $title,
            'summary' => (string) ($definition['summary'] ?? ''),
            'description' => (string) ($definition['description'] ?? ''),
            'level' => (string) ($definition['level'] ?? 'beginner'),
            'category_id' => $skill?->id ?? $course->category_id,
            'estimated_minutes' => array_sum(array_column($lessons, 'minutes')),
            'status' => 'published',
            'created_by' => $course->created_by ?? $author?->id,
            'published_at' => $course->published_at ?? now()->subWeeks(3),
        ])->save();

        foreach ($lessons as $index => $lesson) {
            $sortOrder = $index + 1;
            $module = $course->modules()->firstOrNew(['sort_order' => $sortOrder]);

            // The catalogue video only fills an empty first lesson, so a
            // video an admin chose (for example the live Git video) stays.
            $externalUrl = $module->external_url;
            if ($index === 0 && $video !== null && blank($externalUrl)) {
                $externalUrl = $video['url'];
            }

            $body = $lesson['body'];
            if ($index === 0 && $video !== null && $externalUrl === $video['url']) {
                $body = $this->withVideoCredit($body, $video);
            }

            $module->fill([
                'title' => $lesson['title'],
                'content' => $body,
                'content_type' => $this->contentType($module, $externalUrl),
                'external_url' => $externalUrl,
                'duration_minutes' => $lesson['minutes'],
                'is_published' => true,
            ])->save();
        }

        // Prune only stale catalogue lessons past the current curriculum.
        $course->modules()->where('sort_order', '>', count($lessons))->each(
            fn (CourseModule $module) => $module->delete()
        );

        $this->seedQuiz($course, $title, is_array($definition['quiz'] ?? null) ? $definition['quiz'] : []);
    }

    /**
     * Upsert the course's final quiz and its questions, keeping attempts.
     *
     * @param  array<int, mixed>  $questions
     */
    private function seedQuiz(Course $course, string $title, array $questions): void
    {
        $quizTitle = $title.' — final quiz';
        $quiz = $course->quizzes()->firstOrNew(['title' => $quizTitle]);
        $quiz->fill([
            'description' => 'Answer from what you practised in the lessons. Every question explains the correct answer. You can retake the quiz.',
            'pass_percentage' => 70,
            'is_published' => true,
        ])->save();

        foreach (array_values($questions) as $index => $question) {
            if (! is_array($question)) {
                continue;
            }

            $quiz->questions()->updateOrCreate(
                ['sort_order' => $index + 1],
                [
                    'question' => (string) ($question['question'] ?? $question[0] ?? ''),
                    'options' => $question['options'] ?? $question[1] ?? [],
                    'correct_option' => (int) ($question['correct_option']
                        ?? $question['correct_index']
                        ?? $question['correctIndex']
                        ?? $question[2]
                        ?? 0),
                    'explanation' => (string) ($question['explanation'] ?? $question[3] ?? ''),
                ],
            );
        }

        $quiz->questions()->where('sort_order', '>', count($questions))->each(
            fn (QuizQuestion $question) => $question->delete()
        );

        // One final quiz per catalogue course: drop stale duplicates, but
        // never a quiz that already has learner attempts.
        $course->quizzes()->whereKeyNot($quiz->id)->each(function (Quiz $extra): void {
            if (! $extra->attempts()->exists()) {
                $extra->delete();
            }
        });
    }

    /**
     * Credit the watch-first video at the top of the first lesson, once.
     *
     * @param  array{url: string, title: string, credit: string}  $video
     */
    private function withVideoCredit(string $body, array $video): string
    {
        if (str_contains($body, $video['title'])) {
            return $body;
        }

        $credit = "WATCH FIRST — VIDEO\n"
            ."Press play on the video above before you read: \"{$video['title']}\" ({$video['credit']}). "
            ."Pause it, do each task in this lesson, then tick it off.\n\n";

        return $credit.$body;
    }

    /**
     * Video lessons keep the video type; an admin link stays a link.
     */
    private function contentType(CourseModule $module, ?string $externalUrl): string
    {
        if (blank($externalUrl)) {
            return 'text';
        }

        $probe = new CourseModule(['external_url' => $externalUrl]);

        if ($probe->hasVideo()) {
            return 'video';
        }

        return $module->exists ? $module->content_type->value : 'link';
    }

    /**
     * Flatten module definitions; a module may group nested lessons.
     *
     * @param  array<int, mixed>  $modules
     * @return list<array{title: string, minutes: int, body: string}>
     */
    private function lessons(array $modules, bool $scaffold = true, string $courseTitle = ''): array
    {
        $lessons = [];

        foreach ($modules as $module) {
            if (! is_array($module)) {
                continue;
            }

            $group = isset($module['lessons']) && is_array($module['lessons'])
                ? $module['lessons']
                : [$module];

            foreach ($group as $lesson) {
                if (! is_array($lesson)) {
                    continue;
                }

                $lessons[] = [
                    'title' => (string) ($lesson['title'] ?? ''),
                    'minutes' => (int) ($lesson['minutes'] ?? 0),
                    'body' => (string) ($lesson['body'] ?? ''),
                ];
            }
        }

        if ($scaffold) {
            foreach ($lessons as $i => $lesson) {
                $lessons[$i]['body'] = $this->beginnerWrap($courseTitle, $lesson['title'], $lesson['body']);
            }
        }

        return $lessons;
    }

    /**
     * Plain-language scaffold for absolute beginners, added to every
     * catalogue lesson at seed time: simple-words intro, words to know,
     * a watch-first video script/storyboard, and tick-off task checklist
     * built from the lesson's own step-by-step section.
     */
    private function beginnerWrap(string $courseTitle, string $title, string $body): string
    {
        $analogies = [
            'Git' => 'Think of Git as a notebook that remembers every version of your work, so you can always go back.',
            'HTML' => 'Think of a web page as a house: HTML is the rooms and walls, CSS is the paint and furniture.',
            'JavaScript' => 'JavaScript is like giving the house switches and doors that actually move when you touch them.',
            'Laravel' => 'Laravel is like a well-organised kitchen: it gives you ready tools so you cook the meal, not build the stove.',
            'MySQL' => 'A database is like a tidy register book: each row is one record, each column is one fact about it.',
            'REST' => 'An API is like a waiter: you ask clearly, the kitchen prepares, the waiter brings the answer back.',
            'Communication' => 'Good communication is like giving clear directions: short, kind, and easy to follow.',
        ];
        $glossaries = [
            'Git' => "- Repository (repo) = project folder Git watches\n- Commit = saved snapshot of your work\n- Branch = safe copy of the path to try ideas",
            'HTML' => "- Tag = label that tells the browser what something is\n- Element = one building block on the page\n- Browser = app that shows websites",
            'JavaScript' => "- Variable = named box that holds a value\n- Function = reusable set of instructions\n- Console = place where the browser shows messages and errors",
            'Laravel' => "- Route = address that leads to a page\n- Controller = worker that prepares the page\n- Blade = Laravel template for pages",
            'MySQL' => "- Table = register page with rows and columns\n- Row = one record, like one student\n- Query = question you ask the database",
            'REST' => "- Request = message you send asking for something\n- Response = answer that comes back\n- JSON = simple text format for data",
            'Communication' => "- Audience = people you are speaking to\n- Feedback = helpful response to improve\n- Deadline = agreed finishing time",
        ];
        $analogy = 'We go slowly: watch first, pause, do one small task, tick it off.';
        $glossary = "- Lesson task = one small thing to do, not just read\n- Screenshot = picture of your screen\n- Error = message saying what went wrong";
        foreach ($analogies as $key => $text) {
            if (str_contains($courseTitle, $key)) {
                $analogy = $text;
                $glossary = $glossaries[$key];
                break;
            }
        }

        // Objective first sentence, for the storyboard narration.
        $objective = 'learn '.$title;
        if (preg_match('/OBJECTIVE\s+(.+?)(?:\n\n|WHY THIS MATTERS)/s', $body, $m)) {
            $plain = trim(preg_replace('/\[diagram:[^\]]+\]/', '', $m[1]));
            $objective = trim(strtok($plain, '.')).'.';
        }

        // The lesson's own numbered steps become the tick-off checklist.
        $steps = [];
        if (preg_match('/STEP BY STEP\s+(.+?)(?:\nEXERCISE|\nPROJECT CHECKPOINT)/s', $body, $m)) {
            foreach (preg_split('/\R/', trim($m[1])) as $line) {
                if (preg_match('/^\d+\.\s+(.+)$/', trim($line), $sm)) {
                    $steps[] = trim($sm[1]);
                }
            }
        }
        if ($steps === []) {
            $steps = ['Read the lesson slowly, one section at a time', 'Do the exercise', 'Write what you learned in your own words'];
        }
        $checklist = implode("\n", array_map(fn ($step) => '[ ] '.$step, $steps));
        $firstStep = $steps[0];

        $intro = <<<TXT
START HERE
New to tech? You are welcome here. Do not rush. Watch first, pause, do one task, tick it off. Mistakes are normal and fixable.

IN SIMPLE WORDS
{$analogy}

WORDS TO KNOW
{$glossary}

BEFORE YOU START
[ ] My device is charged or plugged in
[ ] I have my notebook or notes app open
[ ] I will do the tasks, not only read them

WATCH FIRST — VIDEO SCRIPT AND STORYBOARD
Scene 1 (0:00) — Visual: friendly presenter, lesson title in big words. Say: Welcome. Today: {$title}. We go slowly, together.
Scene 2 (0:20) — Visual: simple diagram of the main idea. Say: {$objective}
Scene 3 (0:55) — Visual: hands doing the first task on screen, zoomed in. Say: Pause here. Your first task: {$firstStep}
Scene 4 (1:45) — Visual: checklist ticks appearing one by one. Say: Tick each task only after you do it. If you get stuck, read the error slowly and ask for help with a screenshot.
On-screen text: Watch. Pause. Do it. Tick it.
Captions: turn captions on. Read along if the sound is off.

TXT;

        $outro = <<<TXT

DO IT NOW — YOUR TASK CHECKLIST
{$checklist}
[ ] I wrote one sentence: today I learned…

IF YOU GET STUCK
Stop. Breathe. Read the last step again slowly. Copy the exact error words into search. Ask in the community with a screenshot (hide passwords and codes). Ask the AI tutor below: "Explain this like I am new." Getting stuck is part of learning, not failure.
TXT;

        return $intro."\n".$body.$outro;
    }
}
