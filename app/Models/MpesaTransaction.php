<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MpesaTransaction extends Model
{
    protected $fillable = [
        'provider',
        'direction',
        'transaction_type',
        'amount',
        'currency',
        'phone_number',
        'account_reference',

        'customer_id',
        'loan_id',
        'loan_application_id',
        'savings_account_id',
        'loan_repayment_id',
        'savings_transaction_id',

        'provider_reference',
        'mpesa_receipt_number',
        'merchant_request_id',
        'checkout_request_id',
        'conversation_id',
        'originator_conversation_id',

        'external_reference',
'merchant_reference',

        'result_code',
        'result_description',

        'status',
        'posting_status',
        'failure_reason',

        'raw_payload',
        'received_at',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'raw_payload' => 'array',
            'received_at' => 'datetime',
            'processed_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function loanApplication(): BelongsTo
    {
        return $this->belongsTo(LoanApplication::class);
    }

    public function savingsAccount(): BelongsTo
    {
        return $this->belongsTo(SavingsAccount::class);
    }

    public function loanRepayment(): BelongsTo
    {
        return $this->belongsTo(LoanRepayment::class);
    }

    public function savingsTransaction(): BelongsTo
    {
        return $this->belongsTo(SavingsTransaction::class);
    }
}
