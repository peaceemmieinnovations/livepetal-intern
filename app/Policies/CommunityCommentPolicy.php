<?php

namespace App\Policies;

use App\Models\CommunityComment;
use App\Models\User;

class CommunityCommentPolicy
{
    public function view(?User $user, CommunityComment $comment): bool
    {
        return true;
    }

    /**
     * Signed-in, active members may reply. Suspended accounts are read-only.
     */
    public function create(?User $user): bool
    {
        return $user !== null && $user->isActive() && $user->hasVerifiedEmail();
    }

    public function update(User $user, CommunityComment $comment): bool
    {
        return $user->isActive() && ($comment->user_id === $user->id || $user->isStaff());
    }

    public function delete(User $user, CommunityComment $comment): bool
    {
        return $user->isActive() && ($comment->user_id === $user->id || $user->isStaff());
    }

    public function moderate(User $user): bool
    {
        return $user->isActive() && $user->isStaff();
    }
}
