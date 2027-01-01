<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VideoAccessRequest extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'video_id',
        'status',
        'requested_at',
        'approved_by',
        'approved_at',
        'access_start_at',
        'access_expires_at',
    ];

    protected function casts(): array
    {
        return [
            'requested_at' => 'datetime',
            'approved_at' => 'datetime',
            'access_start_at' => 'datetime',
            'access_expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class, 'video_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function isActive(): bool
    {
        return $this->status === 'approved'
            && $this->access_start_at !== null
            && $this->access_expires_at !== null
            && now()->between($this->access_start_at, $this->access_expires_at);
    }
}
