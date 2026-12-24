<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PettyCashFundingAllocation extends Model
{
    protected $fillable = [
        'funding_release_id',
        'cost_centre_budget_id',
        'cost_centre_id',
        'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function fundingRelease(): BelongsTo
    {
        return $this->belongsTo(PettyCashFundingRelease::class, 'funding_release_id');
    }

    public function budget(): BelongsTo
    {
        return $this->belongsTo(CostCentreBudget::class, 'cost_centre_budget_id');
    }

    public function costCentre(): BelongsTo
    {
        return $this->belongsTo(CostCentre::class);
    }
}