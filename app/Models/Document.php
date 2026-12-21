<?php

namespace App\Models;

use App\Enums\DocumentType;
use App\Enums\ReviewStatus;
use App\Enums\Visibility;
use App\Models\Concerns\ResetsVerificationOnEdit;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'user_id', 'type', 'title', 'description', 'disk', 'path', 'original_name',
    'mime_type', 'size', 'visibility', 'review_status', 'verified_by', 'verified_at',
])]
class Document extends Model
{
    use HasFactory, ResetsVerificationOnEdit, SoftDeletes;

    protected function casts(): array
    {
        return [
            'type' => DocumentType::class,
            'visibility' => Visibility::class,
            'review_status' => ReviewStatus::class,
            'size' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    protected function verificationContentFields(): array
    {
        return ['type', 'title', 'description', 'disk', 'path', 'original_name'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class);
    }

    public function jobApplication(): HasOne
    {
        return $this->hasOne(JobApplication::class);
    }

    public function contents(): string
    {
        return Storage::disk($this->disk)->get($this->path);
    }

    public function fileExists(): bool
    {
        return Storage::disk($this->disk)->exists($this->path);
    }

    public function humanSize(): string
    {
        $bytes = $this->size;

        foreach (['B', 'KB', 'MB', 'GB'] as $unit) {
            if ($bytes < 1024) {
                return round($bytes, $unit === 'B' ? 0 : 1).' '.$unit;
            }

            $bytes /= 1024;
        }

        return round($bytes, 1).' TB';
    }
}
