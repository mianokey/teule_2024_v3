<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonorDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'uploaded_by',
        'opportunity_id',
        'title',
        'category',
        'original_filename',
        'file_path',
        'mime_type',
        'file_size',
        'description',
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(
            DonorFundingOpportunity::class,
            'opportunity_id'
        );
    }
}
