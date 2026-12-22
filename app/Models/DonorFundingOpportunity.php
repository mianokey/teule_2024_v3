<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DonorFundingOpportunity extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'created_by',
        'title',
        'programme',
        'requested_amount',
        'currency',
        'status',
        'opening_date',
        'deadline',
        'submission_date',
        'awarded_amount',
        'requirements',
        'notes',
    ];

    protected $casts = [
        'requested_amount' => 'decimal:2',
        'awarded_amount' => 'decimal:2',
        'opening_date' => 'date',
        'deadline' => 'date',
        'submission_date' => 'date',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(
            DonorDocument::class,
            'opportunity_id'
        );
    }
}
