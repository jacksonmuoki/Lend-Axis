<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected $fillable = [
        'loan_application_id',
        'loan_number',
        'customer_id',
        'loan_product_id',
        'branch_id',
        'loan_officer_id',
        'disbursed_by',
        'principal_amount',
        'interest_rate',
        'interest_method',
        'interest_rate_basis',
        'repayment_frequency',
        'repayment_term',
        'total_interest',
        'total_repayable',
        'installment_amount',
        'outstanding_principal',
        'outstanding_interest',
        'outstanding_balance',
        'first_payment_date',
        'maturity_date',
        'disbursed_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'principal_amount' => 'decimal:2',
            'interest_rate' => 'decimal:4',
            'total_interest' => 'decimal:2',
            'total_repayable' => 'decimal:2',
            'installment_amount' => 'decimal:2',
            'outstanding_principal' => 'decimal:2',
            'outstanding_interest' => 'decimal:2',
            'outstanding_balance' => 'decimal:2',
            'first_payment_date' => 'date',
            'maturity_date' => 'date',
            'disbursed_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(LoanApplication::class, 'loan_application_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(LoanProduct::class, 'loan_product_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function loanOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'loan_officer_id');
    }

    public function disbursedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disbursed_by');
    }

    public function disbursement()
    {
        return $this->hasOne(LoanDisbursement::class);
    }

    public function repayments(): HasMany
    {
        return $this->hasMany(LoanRepayment::class);
    }

    public function repaymentSchedules(): HasMany
    {
        return $this->hasMany(LoanRepaymentSchedule::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}