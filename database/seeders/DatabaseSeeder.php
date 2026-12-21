<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeds reference data only. Every seeder is idempotent, so running it
 * twice is safe and never duplicates records.
 *
 * Demo accounts and known-password users are deliberately not seeded:
 * they must never exist in production. Create the first administrator
 * with InitialAdminSeeder and one-time environment values instead.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            InitialAdminSeeder::class,
            AcademicSeeder::class,
            CohortSeeder::class,
            SkillSeeder::class,
            ReportTemplateSeeder::class,
            SettingsSeeder::class,
            CourseSeeder::class,
        ]);
    }
}
