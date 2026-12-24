<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewPettyCashApproval extends Model
{
    protected $table = 'new_petty_cash_approvals';

    protected $fillable = [
        'requisition_id',
        'user_id',
        'approval_stage',
        'decision',
        'comments',
        'acted_at',
    ];

    protected $casts = [
        'acted_at' => 'datetime',
    ];

    public function requisition(): BelongsTo
    {
        return $this->belongsTo(NewPettyCashRequisition::class, 'requisition_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}