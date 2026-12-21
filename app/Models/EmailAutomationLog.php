<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class EmailAutomationLog extends Model {
 protected $fillable = ['user_id','email','event','dedupe_key','metadata','queued_at'];
 protected function casts(): array { return ['metadata'=>'array','queued_at'=>'datetime']; }
 public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
