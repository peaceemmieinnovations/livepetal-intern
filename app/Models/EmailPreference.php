<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
#[Fillable(['user_id','course_updates','quiz_results','certificates','weekly_digest','newsletter'])]
class EmailPreference extends Model {
 protected function casts(): array { return ['course_updates'=>'boolean','quiz_results'=>'boolean','certificates'=>'boolean','weekly_digest'=>'boolean','newsletter'=>'boolean']; }
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
 public static function forUser(User $user): self { return static::query()->firstOrCreate(['user_id'=>$user->id]); }
}
