<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OperationalAccountTransaction extends Model
{
    protected $fillable = [
        'operational_account_id',
        'cost_centre_id',
        'transaction_date',
        'transaction_type',
        'direction',
        'amount',
        'reference_number',
        'reference_type',
        'reference_id',
        'description',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(OperationalAccount::class, 'operational_account_id');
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