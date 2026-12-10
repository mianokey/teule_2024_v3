<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FundReceipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'finance_period_id',
        'cost_centre_id',
        'receipt_number',
        'amount',
        'received_date',
        'source',
        'payment_reference',
        'description',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'received_date' => 'date',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(
            FinancePeriod::class,
            'finance_period_id'
        );
    }

    public function costCentre(): BelongsTo
    {
        return $this->belongsTo(CostCentre::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}