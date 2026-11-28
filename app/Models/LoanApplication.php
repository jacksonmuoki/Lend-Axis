<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class LoanApplication extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'application_number',
        'customer_id',
        'loan_product_id',
        'branch_id',
        'loan_officer_id',
        'booked_by',
        'requested_amount',
        'repayment_term',
        'repayment_frequency',
        'interest_rate',
        'interest_method',
        'interest_rate_basis',
        'processing_fee_type',
        'processing_fee_value',
        'processing_fee_amount',
        'processing_fee_status',
        'processing_fee_paid_at',
        'status',
        'approved_amount',
        'approved_term',
        'disbursed_amount',
        'disbursed_at',
        'disbursement_method',
        'disbursement_reference',
        'disbursed_by',
        'loan_officer_notes',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'requested_amount' => 'decimal:2',
            'interest_rate' => 'decimal:4',
            'processing_fee_value' => 'decimal:2',
            'processing_fee_amount' => 'decimal:2',
            'approved_amount' => 'decimal:2',
            'disbursed_amount' => 'decimal:2',
            'processing_fee_paid_at' => 'datetime',
            'disbursed_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Main Relationships
    |--------------------------------------------------------------------------
    */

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

    public function bookedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'booked_by');
    }

    public function disbursedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disbursed_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Processing Fee
    |--------------------------------------------------------------------------
    */

    public function processingFeePayments(): HasMany
    {
        return $this->hasMany(LoanProcessingFeePayment::class);
    }


    public function loan()
    {
        return $this->hasOne(Loan::class, 'loan_application_id');
    }
    /*
    |--------------------------------------------------------------------------
    | Approval Relationships
    |--------------------------------------------------------------------------
    */

    public function approvals(): HasMany
    {
        return $this->hasMany(LoanApplicationApproval::class);
    }

    public function approvalLogs(): HasMany
    {
        return $this->hasMany(LoanApplicationApprovalLog::class)
            ->orderBy('performed_at');
    }

    /*
    |--------------------------------------------------------------------------
    | Guarantors
    |--------------------------------------------------------------------------
    */

    public function guarantors(): BelongsToMany
    {
        return $this->belongsToMany(
            Guarantor::class,
            'loan_application_guarantors'
        )->withPivot('guarantee_amount')
            ->withTimestamps();
    }
}
