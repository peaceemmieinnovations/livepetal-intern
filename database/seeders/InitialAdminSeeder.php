<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Creates the first administrator from one-time environment values:
 *
 *   INITIAL_ADMIN_NAME, INITIAL_ADMIN_EMAIL, INITIAL_ADMIN_PASSWORD
 *
 * Without those values this seeder does nothing. Remove the password from
 * the environment immediately after seeding and enable two-factor auth.
 */
class InitialAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('INITIAL_ADMIN_EMAIL');
        $password = env('INITIAL_ADMIN_PASSWORD');

        if (blank($email) || blank($password)) {
            return;
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => env('INITIAL_ADMIN_NAME', 'LivePetal Administrator'),
                'username' => 'admin',
                'role' => UserRole::SuperAdmin->value,
                'status' => User::STATUS_ACTIVE,
                'email_verified_at' => now(),
                'password' => Hash::make($password),
                'onboarding_completed_at' => now(),
                'approved_at' => now(),
            ],
        );
    }
}
