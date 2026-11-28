<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavingsTransaction extends Model
{
    protected $fillable = [
        'savings_account_id',
        'transaction_number',
        'type',
        'amount',
        'balance_before',
        'balance_after',
        'payment_method',
        'reference',
        'related_loan_application_id',
        'received_by',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'balance_before' => 'decimal:2',
            'balance_after' => 'decimal:2',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(
            SavingsAccount::class,
            'savings_account_id'
        );
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function loanApplication(): BelongsTo
    {
        return $this->belongsTo(
            LoanApplication::class,
            'related_loan_application_id'
        );
    }
}
