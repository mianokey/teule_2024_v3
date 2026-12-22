<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Donor extends Model
{
    use HasFactory;

    protected $fillable = [
        // Existing donor information
        'donor_number',
        'name',
        'phone',
        'email',
        'organization',
        'address',
        'notes',

        // Donor mapping
        'donor_type',
        'mapping_status',
        'country',
        'city',
        'website',

        // Contact information
        'contact_person',
        'contact_designation',
        'contact_email',
        'contact_phone',

        // Funding profile
        'funding_interests',
        'geographical_focus',
        'funding_minimum',
        'funding_maximum',
        'funding_currency',
        'funding_cycle',
        'application_method',
        'eligibility_requirements',

        // Relationship management
        'mapping_priority',
        'mapping_score',
        'last_contacted_at',
        'next_follow_up_at',
        'mapping_notes',
    ];

    protected $casts = [
        'funding_minimum' => 'decimal:2',
        'funding_maximum' => 'decimal:2',
        'mapping_score' => 'integer',
        'last_contacted_at' => 'datetime',
        'next_follow_up_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Existing donation relationships
    |--------------------------------------------------------------------------
    */

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    // Retains the existing donation email/SMS relationship.
    public function communications(): HasMany
    {
        return $this->hasMany(DonationCommunication::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relationship management communications
    |--------------------------------------------------------------------------
    */

    public function relationshipCommunications(): HasMany
    {
        return $this->hasMany(DonorCommunication::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Team assignments
    |--------------------------------------------------------------------------
    */

    public function teamMembers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'donor_user')
            ->withPivot([
                'role',
                'assigned_by',
                'assigned_at',
            ])
            ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | Tasks
    |--------------------------------------------------------------------------
    */

    public function tasks(): HasMany
    {
        return $this->hasMany(DonorTask::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Engagement assessments
    |--------------------------------------------------------------------------
    */

    public function engagementAssessments(): HasMany
    {
        return $this->hasMany(DonorEngagementAssessment::class);
    }

    public function latestEngagementAssessment()
    {
        return $this->hasOne(DonorEngagementAssessment::class)
            ->latestOfMany('assessed_at');
    }

    /*
    |--------------------------------------------------------------------------
    | Funding opportunities
    |--------------------------------------------------------------------------
    */

    public function fundingOpportunities(): HasMany
    {
        return $this->hasMany(DonorFundingOpportunity::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Documents
    |--------------------------------------------------------------------------
    */

    public function documents(): HasMany
    {
        return $this->hasMany(DonorDocument::class);
    }
}
