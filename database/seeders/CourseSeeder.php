<?php

namespace Database\Seeders;

use App\Models\Course;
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
use Illuminate\Support\Str;

/**
 * The free LivePetal Academy catalogue: full beginner-to-pro lessons.
 *
 * Each course definition lives in Database\Seeders\Courses so a course can
 * be reviewed and committed on its own. Re-running this seeder clears the
 * old lessons and quizzes for these courses and replaces them with the
 * current curriculum, so stale thin lessons never survive an update.
 * Lesson completions and quiz attempts for replaced lessons are removed
 * by cascade; enrolments and certificates are kept.
 */
class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('role', 'super_admin')->first()
            ?? User::query()->where('role', 'admin')->first();

        $definitions = [
            BeginnerTechCourse::definition(),
            GitCourse::definition(),
            HtmlCssCourse::definition(),
            JavaScriptCourse::definition(),
            LaravelCourse::definition(),
            MySqlCourse::definition(),
            RestApiCourse::definition(),
            CommunicationCourse::definition(),
        ];

        $slugs = [];

        foreach ($definitions as $definition) {
            $slug = Str::slug($definition['title']);
            $slugs[] = $slug;
            $skill = Skill::query()->where('slug', Str::slug($definition['skill']))->first();
            $lessons = $this->lessons($definition['modules'], $definition['beginner_scaffold'] ?? true, $definition['title']);

            $course = Course::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $definition['title'],
                    'summary' => $definition['summary'],
                    'description' => $definition['description'],
                    'level' => $definition['level'],
                    'category_id' => $skill?->id,
                    'estimated_minutes' => array_sum(array_column($lessons, 'minutes')),
                    'status' => 'published',
                    'created_by' => $author?->id,
                    'published_at' => now()->subWeeks(3),
                ],
            );

            // Clear every old lesson and quiz, then write the full curriculum.
            $course->quizzes()->each(fn ($quiz) => $quiz->delete());
            $course->modules()->each(fn ($module) => $module->delete());

            foreach ($lessons as $index => $lesson) {
                $course->modules()->create([
                    'title' => $lesson['title'],
                    'content' => $lesson['body'],
                    'content_type' => ($slug === 'start-here-tech-from-zero' && $index === 0) ? 'video' : 'text',
                    'external_url' => ($slug === 'start-here-tech-from-zero' && $index === 0) ? '/videos/beginner-intro.mp4' : null,
                    'duration_minutes' => $lesson['minutes'],
                    'sort_order' => $index + 1,
                    'is_published' => true,
                ]);
            }

            $quiz = $course->quizzes()->create([
                'title' => $definition['title'].' — final quiz',
                'description' => 'Answer from what you practised in the lessons. Every question explains the correct answer. You can retake the quiz.',
                'pass_percentage' => 70,
                'is_published' => true,
            ]);

            foreach ($definition['quiz'] as $index => $question) {
                $quiz->questions()->create([
                    'question' => $question['question'] ?? $question[0],
                    'options' => $question['options'] ?? $question[1],
                    'correct_option' => $question['correct_option']
                        ?? $question['correct_index']
                        ?? $question['correctIndex']
                        ?? $question[2],
                    'explanation' => $question['explanation'] ?? $question[3],
                    'sort_order' => $index + 1,
                ]);
            }
        }

        // Any course outside the current catalogue keeps no old lessons:
        // clear its modules/quizzes and unpublish it rather than deleting
        // the course row or its enrolments.
        Course::query()->whereNotIn('slug', $slugs)->each(function (Course $course) {
            $course->quizzes()->each(fn ($quiz) => $quiz->delete());
            $course->modules()->each(fn ($module) => $module->delete());
            $course->update(['status' => 'draft', 'published_at' => null]);
        });
    }

    /**
     * Flatten module definitions; a module may group nested lessons.
     *
     * @return list<array{title: string, minutes: int, body: string}>
     */
    private function lessons(array $modules, bool $scaffold = true, string $courseTitle = ''): array
    {
        $lessons = [];

        foreach ($modules as $module) {
            if (isset($module['lessons']) && is_array($module['lessons'])) {
                foreach ($module['lessons'] as $lesson) {
                    $lessons[] = $lesson;
                }
            } else {
                $lessons[] = $module;
            }
        }

        if ($scaffold) {
            foreach ($lessons as $i => $lesson) {
                $lessons[$i]['body'] = $this->beginnerWrap($courseTitle, $lesson['title'], (string) $lesson['body']);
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
