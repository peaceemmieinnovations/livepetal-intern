<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    /**
     * The public catalogue is open to everyone; only published courses are
     * ever routed.
     */
    public function view(?User $user, Course $course): bool
    {
        return true;
    }

    /**
     * Any signed-up, active member may start any free course.
     * Suspended accounts cannot enrol.
     */
    public function enroll(?User $user, Course $course): bool
    {
        return $user !== null && $user->isActive();
    }

    /**
     * The catalogue is authored by staff.
     */
    public function create(User $user): bool
    {
        return $user->isActive() && $user->isStaff();
    }

    public function update(User $user, Course $course): bool
    {
        return $user->isActive() && $user->isStaff();
    }

    public function delete(User $user, Course $course): bool
    {
        return $user->isActive() && $user->isStaff();
    }
}
