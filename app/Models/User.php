<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use NotificationChannels\WebPush\HasPushSubscriptions;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;



class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, HasPushSubscriptions;
    

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function details()
    {
        return $this->hasMany(UserDetail::class);
    }
    

    /*
|--------------------------------------------------------------------------
| Donor team assignments
|--------------------------------------------------------------------------
*/

public function assignedDonors(): BelongsToMany
{
    return $this->belongsToMany(Donor::class, 'donor_user')
        ->withPivot([
            'role',
            'assigned_by',
            'assigned_at',
        ])
        ->withTimestamps();
}

/*
|--------------------------------------------------------------------------
| Donor tasks
|--------------------------------------------------------------------------
*/

public function assignedDonorTasks(): HasMany
{
    return $this->hasMany(DonorTask::class, 'assigned_to');
}

public function createdDonorTasks(): HasMany
{
    return $this->hasMany(DonorTask::class, 'created_by');
}

/*
|--------------------------------------------------------------------------
| Donor communications
|--------------------------------------------------------------------------
*/

public function recordedDonorCommunications(): HasMany
{
    return $this->hasMany(
        DonorCommunication::class,
        'recorded_by'
    );
}

/*
|--------------------------------------------------------------------------
| Engagement assessments
|--------------------------------------------------------------------------
*/

public function donorAssessments(): HasMany
{
    return $this->hasMany(
        DonorEngagementAssessment::class,
        'assessed_by'
    );
}

/*
|--------------------------------------------------------------------------
| Funding opportunities
|--------------------------------------------------------------------------
*/

public function createdDonorOpportunities(): HasMany
{
    return $this->hasMany(
        DonorFundingOpportunity::class,
        'created_by'
    );
}

/*
|--------------------------------------------------------------------------
| Donor documents
|--------------------------------------------------------------------------
*/

public function uploadedDonorDocuments(): HasMany
{
    return $this->hasMany(DonorDocument::class, 'uploaded_by');
}

}
