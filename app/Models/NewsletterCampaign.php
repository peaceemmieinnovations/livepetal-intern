<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
#[Fillable(['created_by','subject','preheader','heading','body','cta_label','cta_url','audience','status','scheduled_at','queued_at','sent_at','recipients_count','sent_count','failed_count'])]
class NewsletterCampaign extends Model {
 public const STATUS_DRAFT='draft'; public const STATUS_QUEUED='queued'; public const STATUS_SENDING='sending'; public const STATUS_SENT='sent'; public const STATUS_FAILED='failed';
 protected function casts(): array { return ['scheduled_at'=>'datetime','queued_at'=>'datetime','sent_at'=>'datetime']; }
 public function creator(): BelongsTo { return $this->belongsTo(User::class,'created_by'); }
 public function deliveries(): HasMany { return $this->hasMany(NewsletterDelivery::class); }
}
