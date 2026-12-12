<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DarajaTransaction extends Model
{
    protected $fillable = [
        'transaction_type',
        'direction',
        'local_reference',
        'provider_receipt',
        'conversation_id',
        'originator_conversation_id',
        'account_reference',
        'phone_number',
        'customer_id',
        'loan_application_id',
        'loan_id',
        'loan_repayment_id',
        'initiated_by',
        'amount',
        'first_payment_date',
        'allocated_amount',
        'suspense_amount',
        'currency',
        'status',
        'result_code',
        'result_description',
        'request_payload',
        'response_payload',
        'callback_payload',
        'transacted_at',
        'processed_at',
        'loan_finalized_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'allocated_amount' => 'decimal:2',
            'suspense_amount' => 'decimal:2',
            'first_payment_date' => 'date',
            'request_payload' => 'array',
            'response_payload' => 'array',
            'callback_payload' => 'array',
            'transacted_at' => 'datetime',
            'processed_at' => 'datetime',
            'loan_finalized_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function loanApplication(): BelongsTo
    {
        return $this->belongsTo(LoanApplication::class);
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function loanRepayment(): BelongsTo
    {
        return $this->belongsTo(LoanRepayment::class);
    }

    public function repayments(): HasMany
    {
        return $this->hasMany(LoanRepayment::class, 'daraja_transaction_id');
    }

    public function initiatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiated_by');
    }

    public function reconciliationLogs(): HasMany
    {
        return $this->hasMany(DarajaReconciliationLog::class);
    }
}
