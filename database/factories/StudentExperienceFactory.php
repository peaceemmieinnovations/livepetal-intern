<?php
namespace Database\Factories;use App\Models\StudentProfile;use Illuminate\Database\Eloquent\Factories\Factory;
class StudentExperienceFactory extends Factory{public function definition():array{return['student_profile_id'=>StudentProfile::factory(),'title'=>fake()->sentence(5),'summary'=>fake()->paragraph(),'lessons'=>fake()->paragraph(),'status'=>'published','published_at'=>now()];}}
