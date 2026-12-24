<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NewPettyCashRequisition extends Model
{
    protected $table = 'new_petty_cash_requisitions';

    protected $fillable = [
        'finance_period_id',
        'requisition_number',
        'requested_by',
        'payee_id',
        'payment_type',
        'payment_medium',
        'total_amount',
        'purpose',
        'details',
        'status',
        'submitted_at',
        'created_by',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'submitted_at' => 'datetime',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(FinancePeriod::class, 'finance_period_id');
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function payee(): BelongsTo
    {
        return $this->belongsTo(Payee::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(NewPettyCashRequisitionItem::class, 'requisition_id');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(NewPettyCashApproval::class, 'requisition_id');
    }

    public function disbursements(): HasMany
    {
        return $this->hasMany(NewPettyCashDisbursement::class, 'requisition_id');
    }

    public function accountabilities(): HasMany
    {
        return $this->hasMany(NewPettyCashAccountability::class, 'requisition_id');
    }
}