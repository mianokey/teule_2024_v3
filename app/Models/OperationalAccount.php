<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OperationalAccount extends Model
{
    protected $fillable = [
        'account_name',
        'account_type',
        'account_number',
        'provider',
        'is_active',
        'description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(OperationalAccountTransaction::class);
    }

    public function fundingReleases(): HasMany
    {
        return $this->hasMany(PettyCashFundingRelease::class);
    }

    public function disbursements(): HasMany
    {
        return $this->hasMany(NewPettyCashDisbursement::class);
    }
}