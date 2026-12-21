<?php

namespace Database\Seeders;

use App\Actions\ChangeUserRole;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Peace (peaceemmieinnovations@gmail.com) is the sole super administrator.
 * If the account exists it is promoted and every other super admin is
 * demoted. If it does not exist, it is created only when a one-time
 * INITIAL_ADMIN_PASSWORD is provided in the environment; remove that
 * password immediately after seeding. No password is ever committed.
 */
class InitialAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = ChangeUserRole::SUPER_ADMIN_EMAIL;
        $existing = User::query()->where('email', $email)->first();

        if ($existing !== null) {
            ChangeUserRole::ensureSoleSuperAdmin();

            return;
        }

        $password = env('INITIAL_ADMIN_PASSWORD');

        if (blank($password)) {
            return;
        }

        User::query()->create([
            'name' => env('INITIAL_ADMIN_NAME', 'Peace Olamiposi Folorunso'),
            'username' => 'peace',
            'email' => $email,
            'role' => UserRole::SuperAdmin->value,
            'status' => User::STATUS_ACTIVE,
            'email_verified_at' => now(),
            'password' => Hash::make($password),
            'onboarding_completed_at' => now(),
            'approved_at' => now(),
        ]);

        ChangeUserRole::ensureSoleSuperAdmin();
    }
}
