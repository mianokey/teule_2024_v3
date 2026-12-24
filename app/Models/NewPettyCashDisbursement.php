<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewPettyCashDisbursement extends Model
{
    protected $table = 'new_petty_cash_disbursements';

    protected $fillable = [
        'requisition_id',
        'operational_account_id',
        'disbursement_number',
        'amount',
        'disbursement_date',
        'payment_reference',
        'recipient_name',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'disbursement_date' => 'date',
    ];

    public function requisition(): BelongsTo
    {
        return $this->belongsTo(NewPettyCashRequisition::class, 'requisition_id');
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(OperationalAccount::class, 'operational_account_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}