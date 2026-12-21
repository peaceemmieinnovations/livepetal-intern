<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
#[Fillable(['user_id','name','email','status','source','token','subscribed_at','unsubscribed_at'])]
class NewsletterSubscriber extends Model {
 public const STATUS_SUBSCRIBED='subscribed'; public const STATUS_UNSUBSCRIBED='unsubscribed';
 protected function casts(): array { return ['subscribed_at'=>'datetime','unsubscribed_at'=>'datetime']; }
 protected static function booted(): void { static::creating(fn (self $s) => $s->token ??= Str::random(64)); }
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
 public function deliveries(): HasMany { return $this->hasMany(NewsletterDelivery::class); }
 public function scopeSubscribed(Builder $q): Builder { return $q->where('status', self::STATUS_SUBSCRIBED); }
 public function unsubscribeUrl(): string { return route('newsletter.unsubscribe', $this->token); }
 public function unsubscribe(): void { $this->forceFill(['status'=>self::STATUS_UNSUBSCRIBED,'unsubscribed_at'=>now()])->save(); }
}
