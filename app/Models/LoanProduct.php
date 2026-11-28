<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanProduct extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'description',
        'minimum_amount',
        'maximum_amount',
        'interest_rate',
        'interest_method',
        'interest_rate_basis',
        'minimum_term',
        'maximum_term',
        'repayment_frequency',
        'processing_fee_type',
        'processing_fee_value',
        'minimum_processing_fee',
        'maximum_processing_fee',
        'requires_guarantor',
        'minimum_guarantors',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'minimum_amount' => 'decimal:2',
            'maximum_amount' => 'decimal:2',
            'interest_rate' => 'decimal:4',
            'processing_fee_value' => 'decimal:2',
            'minimum_processing_fee' => 'decimal:2',
            'maximum_processing_fee' => 'decimal:2',
            'requires_guarantor' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(LoanApplication::class);
    }
}