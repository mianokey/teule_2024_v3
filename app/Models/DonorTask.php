<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonorTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'communication_id',
        'assigned_to',
        'created_by',
        'title',
        'description',
        'priority',
        'status',
        'due_at',
        'remind_at',
        'last_reminded_at',
        'reminder_count',
        'completed_at',
        'completion_notes',
    ];

    protected $casts = [
        'due_at' => 'datetime',
        'remind_at' => 'datetime',
        'last_reminded_at' => 'datetime',
        'completed_at' => 'datetime',
        'reminder_count' => 'integer',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function communication(): BelongsTo
    {
        return $this->belongsTo(
            DonorCommunication::class,
            'communication_id'
        );
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
