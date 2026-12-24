<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PettyCashFundingRelease extends Model
{
    protected $fillable = [
        'finance_period_id',
        'operational_account_id',
        'release_number',
        'total_amount',
        'transfer_date',
        'payment_reference',
        'status',
        'description',
        'created_by',
        'posted_by',
        'posted_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'transfer_date' => 'date',
        'posted_at' => 'datetime',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(FinancePeriod::class, 'finance_period_id');
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(OperationalAccount::class, 'operational_account_id');
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(PettyCashFundingAllocation::class, 'funding_release_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function poster(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }
}