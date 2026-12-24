<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewPettyCashRequisitionItem extends Model
{
    protected $table = 'new_petty_cash_requisition_items';

    protected $fillable = [
        'requisition_id',
        'cost_centre_budget_id',
        'cost_centre_id',
        'description',
        'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function requisition(): BelongsTo
    {
        return $this->belongsTo(NewPettyCashRequisition::class, 'requisition_id');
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