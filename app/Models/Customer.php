<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Customer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'customer_number',
        'national_id',
        'national_id_type',
        'passport_number',
        'kra_pin',

        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'date_of_birth',
        'marital_status',
        'profile_photo',

        'phone',
        'alternative_phone',
        'email',

        'county',
        'sub_county',
        'ward',
        'village',
        'estate',
        'physical_address',
        'postal_address',

        'employment_status',
        'occupation',
        'employer_name',
        'business_name',
        'business_type',
        'monthly_income',
        'monthly_expenses',
        'loan_limit',
        'work_address',

        'next_of_kin_name',
        'next_of_kin_relationship',
        'next_of_kin_phone',
        'next_of_kin_id_number',
        'next_of_kin_address',

        'branch_id',
        'loan_officer_id',

        'status',
        'is_active',
        'blacklisted',
        'blacklist_reason',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'monthly_income' => 'decimal:2',
            'monthly_expenses' => 'decimal:2',
            'loan_limit' => 'decimal:2',

            'is_active' => 'boolean',
            'blacklisted' => 'boolean',

            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->first_name,
            $this->middle_name,
            $this->last_name,
        ])));
    }

    /*
    |--------------------------------------------------------------------------
    | Organisation relationships
    |--------------------------------------------------------------------------
    */

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function loanOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'loan_officer_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Loan relationships
    |--------------------------------------------------------------------------
    */

    public function loanApplications(): HasMany
    {
        return $this->hasMany(LoanApplication::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Customer approval relationships
    |--------------------------------------------------------------------------
    */

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function savingsAccount(): HasOne
    {
        return $this->hasOne(SavingsAccount::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Guarantor relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Guarantor records registered against this customer's loan.
     */
    public function guarantors(): HasMany
    {
        return $this->hasMany(Guarantor::class, 'customer_id');
    }

    /**
     * Explicit alias for the guarantor records.
     */
    public function guarantorRecords(): HasMany
    {
        return $this->hasMany(Guarantor::class, 'customer_id');
    }

    /**
     * Legacy CustomerGuarantor relationship.
     * Retained for compatibility with existing application features.
     */
    public function legacyGuarantors(): HasMany
    {
        return $this->hasMany(CustomerGuarantor::class);
    }

    /**
     * Customers whose loans this customer guarantees through
     * the legacy CustomerGuarantor relationship.
     */
    public function guaranteedCustomers(): HasMany
    {
        return $this->hasMany(
            CustomerGuarantor::class,
            'guarantor_customer_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Other customer relationships
    |--------------------------------------------------------------------------
    */

    public function documents(): HasMany
    {
        return $this->hasMany(CustomerDocument::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(CustomerAddress::class);
    }

    public function employments(): HasMany
    {
        return $this->hasMany(CustomerEmployment::class);
    }

    public function nextOfKin(): HasMany
    {
        return $this->hasMany(CustomerNextOfKin::class);
    }

    public function businesses(): HasMany
    {
        return $this->hasMany(CustomerBusiness::class);
    }
}
