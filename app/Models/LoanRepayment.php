<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanRepayment extends Model
{
    protected $fillable = [
        'loan_id',
        'customer_id',
        'daraja_transaction_id',
        'receipt_number',
        'amount',
        'payment_method',
        'reference',
        'received_by',
        'paid_at',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function darajaTransaction(): BelongsTo
    {
        return $this->belongsTo(
            DarajaTransaction::class,
            'daraja_transaction_id'
        );
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(
            LoanRepaymentAllocation::class,
            'loan_repayment_id'
        );
    }
}
