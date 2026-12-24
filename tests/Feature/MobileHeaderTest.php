<?php

namespace Tests\Feature;

use App\Models\Course;
use Database\Seeders\CourseSeeder;
use Database\Seeders\SkillSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MobileHeaderTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_header_keeps_brand_and_sign_in_visible_on_mobile(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('whitespace-nowrap">LivePetal', false)
            ->assertSee('lp-header', false)
            ->assertSee('lp-mobile-menu', false)
            ->assertSee('Create account')
            ->assertDontSee('[scrollbar-width:none]', false)
            ->assertDontSee('<span class="truncate">LivePetal', false);
    }

    public function test_academy_catalogue_has_real_courses_lessons_and_quizzes(): void
    {
        $this->seed(SkillSeeder::class);
        $this->seed(CourseSeeder::class);

        $this->assertSame(8, Course::query()->published()->count());

        foreach (Course::query()->published()->with(['modules', 'quizzes.questions'])->get() as $course) {
            $this->assertGreaterThanOrEqual(5, $course->modules->count(), $course->title);
            $this->assertSame(1, $course->quizzes->where('is_published', true)->count(), $course->title);
            $this->assertSame($course->slug === 'start-here-tech-from-zero' ? 8 : 10, $course->quizzes->first()->questions->count(), $course->title);
            $this->assertStringContainsString($course->slug === 'start-here-tech-from-zero' ? 'DO IT NOW' : 'DELIVERABLE', $course->modules->first()->content);
        }

        $this->get('/courses')->assertOk()->assertSee('8');
    }
}
