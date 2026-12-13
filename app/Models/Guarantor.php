<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Guarantor extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'customer_id',
        'registered_guarantor_id',
        'full_name',
        'national_id',
        'phone',
        'alternative_phone',
        'email',
        'relationship',
        'county',
        'sub_county',
        'ward',
        'village',
        'physical_address',
        'occupation',
        'employer_name',
        'monthly_income',
        'guarantee_amount',
        'status',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'monthly_income' => 'decimal:2',
            'guarantee_amount' => 'decimal:2',
        ];
    }

    /**
     * The customer whose loan is being guaranteed.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class,
            'customer_id'
        );
    }

    /**
     * The guarantor, if they are already a registered customer.
     */
    public function registeredGuarantor(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class,
            'registered_guarantor_id'
        );
    }

    /**
     * User who created the guarantor record.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    /**
     * User who approved the guarantor.
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'approved_by'
        );
    }

    /**
     * User who rejected the guarantor.
     */
    public function rejectedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'rejected_by'
        );
    }

    /**
     * Loan applications associated with this guarantor.
     */
    public function loanApplications(): BelongsToMany
    {
        return $this->belongsToMany(
            LoanApplication::class,
            'loan_application_guarantors'
        )
            ->withPivot('guarantee_amount')
            ->withTimestamps();
    }
}
