<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Skill;
use App\Models\User;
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
            $lessons = $this->lessons($definition['modules']);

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
                    'content_type' => 'text',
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
    private function lessons(array $modules): array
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

        return $lessons;
    }
}
