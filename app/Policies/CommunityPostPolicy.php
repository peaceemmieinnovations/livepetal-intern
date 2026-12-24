<?php

namespace App\Policies;

use App\Models\CommunityPost;
use App\Models\User;

class CommunityPostPolicy
{
    public function view(?User $user, CommunityPost $post): bool
    {
        return true;
    }

    /**
     * Signed-in, active members contribute to the community feed.
     * A suspended account keeps read access only.
     */
    public function create(?User $user): bool
    {
        return $user !== null && $user->isActive() && $user->hasVerifiedEmail();
    }

    /**
     * The author, staff and administrators may edit a post.
     */
    public function update(User $user, CommunityPost $post): bool
    {
        return $user->isActive() && ($post->user_id === $user->id || $user->isStaff());
    }

    public function delete(User $user, CommunityPost $post): bool
    {
        return $user->isActive() && ($post->user_id === $user->id || $user->isStaff());
    }

    /**
     * A problem or question can be marked solved by its author or by staff.
     */
    public function solve(User $user, CommunityPost $post): bool
    {
        return $user->isActive()
            && $post->isAnswerable()
            && ($post->user_id === $user->id || $user->isStaff());
    }

    public function unsolve(User $user, CommunityPost $post): bool
    {
        return $user->isActive() && ($post->user_id === $user->id || $user->isStaff());
    }

    /**
     * Pinning and moderation are staff decisions.
     */
    public function moderate(User $user): bool
    {
        return $user->isActive() && $user->isStaff();
    }
}
