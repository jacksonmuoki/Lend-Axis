<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerEmployment extends Model
{
    protected $fillable = [
        'customer_id',
        'employment_status',
        'occupation',
        'employer_name',
        'business_name',
        'business_type',
        'monthly_income',
        'monthly_expenses',
        'work_address',
        'started_at',
        'ended_at',
        'is_current',
    ];

    protected function casts(): array
    {
        return [
            'monthly_income' => 'decimal:2',
            'monthly_expenses' => 'decimal:2',
            'started_at' => 'date',
            'ended_at' => 'date',
            'is_current' => 'boolean',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}