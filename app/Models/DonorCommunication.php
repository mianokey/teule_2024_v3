<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DonorCommunication extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'recorded_by',
        'channel',
        'direction',
        'subject',
        'content',
        'outcome',
        'commitments',
        'next_actions',
        'communicated_at',
        'next_communication_at',
        'email_message_id',
        'email_thread_id',
        'provider',
        'participants',
    ];

    protected $casts = [
        'communicated_at' => 'datetime',
        'next_communication_at' => 'datetime',
        'participants' => 'array',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(DonorTask::class, 'communication_id');
    }
}
