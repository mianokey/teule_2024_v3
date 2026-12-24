<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewPettyCashAccountability extends Model
{
    protected $table = 'new_petty_cash_accountabilities';

    protected $fillable = [
        'requisition_id',
        'disbursement_id',
        'cost_centre_id',
        'entry_type',
        'amount',
        'entry_date',
        'reference_number',
        'receipt_path',
        'description',
        'recorded_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'entry_date' => 'date',
    ];

    public function requisition(): BelongsTo
    {
        return $this->belongsTo(NewPettyCashRequisition::class, 'requisition_id');
    }

    public function disbursement(): BelongsTo
    {
        return $this->belongsTo(NewPettyCashDisbursement::class, 'disbursement_id');
    }

    public function costCentre(): BelongsTo
    {
        return $this->belongsTo(CostCentre::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}