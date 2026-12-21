<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $community_post_id
 * @property int $user_id
 */
class CommunityPostLike extends Model
{
    protected $fillable = ['community_post_id', 'user_id'];

    /** @use HasFactory<CommunityPostLikeFactory> */
    use HasFactory;

    public function post(): BelongsTo
    {
        return $this->belongsTo(CommunityPost::class, 'community_post_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
