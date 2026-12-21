<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class CourseCertificate extends Model
{
    protected $fillable = [
        'uuid', 'course_id', 'user_id', 'recipient_name', 'serial_number',
        'issued_at', 'document_id',
    ];

    use HasFactory;

    protected function casts(): array
    {
        return [
            'uuid' => 'string',
            'issued_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $certificate): void {
            $certificate->uuid ??= (string) Str::uuid();
            $certificate->serial_number ??= static::generateSerialNumber();
            $certificate->issued_at ??= now();
        });
    }

    /**
     * Random serial, not count()+1: counting races under concurrent
     * issuance (two learners finishing together pick the same next
     * number) and reuses numbers after deletions. The unique index on
     * serial_number remains the backstop; the issuer retries on the
     * rare collision.
     */
    public static function generateSerialNumber(): string
    {
        do {
            $serial = sprintf(
                'LIVEPETAL-%s-%s',
                now()->format('Y'),
                strtoupper(Str::random(6)),
            );
        } while (static::query()->where('serial_number', $serial)->exists());

        return $serial;
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function verifyUrl(): string
    {
        return route('certificates.verify', $this->uuid);
    }

    public function downloadUrl(): string
    {
        return route('certificates.download', $this->uuid);
    }
}
