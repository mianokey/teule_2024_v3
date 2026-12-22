<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonorEngagementAssessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'assessed_by',
        'responsiveness',
        'programme_interest',
        'willingness_to_engage',
        'information_requests',
        'meeting_participation',
        'funding_alignment',
        'demonstrated_commitment',
        'total_score',
        'evidence',
        'notes',
        'assessed_at',
    ];

    protected $casts = [
        'responsiveness' => 'integer',
        'programme_interest' => 'integer',
        'willingness_to_engage' => 'integer',
        'information_requests' => 'integer',
        'meeting_participation' => 'integer',
        'funding_alignment' => 'integer',
        'demonstrated_commitment' => 'integer',
        'total_score' => 'integer',
        'assessed_at' => 'datetime',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function assessedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessed_by');
    }
}
