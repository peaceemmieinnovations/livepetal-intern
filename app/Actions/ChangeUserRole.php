<?php

namespace App\Actions;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Role hierarchy: super_admin > admin > supervisor > student > member.
 * Only the super administrator may grant or revoke roles, and there is
 * exactly one super administrator: Peace.
 */
class ChangeUserRole
{
    public const SUPER_ADMIN_EMAIL = 'peaceemmieinnovations@gmail.com';

    public function execute(User $actor, User $target, UserRole $role): User
    {
        abort_unless($actor->isSuperAdmin() && $actor->isActive(), 403);
        abort_if($role === UserRole::SuperAdmin && $target->email !== self::SUPER_ADMIN_EMAIL, 422);
        abort_if($target->email === self::SUPER_ADMIN_EMAIL && $role !== UserRole::SuperAdmin, 422);

        return DB::transaction(function () use ($target, $role): User {
            if ($role === UserRole::SuperAdmin) {
                User::query()
                    ->where('role', UserRole::SuperAdmin->value)
                    ->whereKeyNot($target->getKey())
                    ->update(['role' => UserRole::Admin->value]);
            }

            $target->forceFill(['role' => $role->value])->save();

            return $target->refresh();
        });
    }

    public static function ensureSoleSuperAdmin(): void
    {
        $peace = User::query()->where('email', self::SUPER_ADMIN_EMAIL)->first();

        if ($peace === null) {
            return;
        }

        DB::transaction(function () use ($peace): void {
            User::query()
                ->where('role', UserRole::SuperAdmin->value)
                ->whereKeyNot($peace->getKey())
                ->update(['role' => UserRole::Admin->value]);

            $peace->forceFill([
                'role' => UserRole::SuperAdmin->value,
                'status' => User::STATUS_ACTIVE,
                'approved_at' => $peace->approved_at ?? now(),
            ])->save();
        });
    }
}
