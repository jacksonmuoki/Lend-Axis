<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DarajaReconciliationLog extends Model
{
    protected $fillable = [
        'daraja_transaction_id',
        'performed_by',
        'action',
        'previous_status',
        'new_status',
        'amount',
        'matched_customer_id',
        'matched_loan_id',
        'notes',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'metadata' => 'array',
        ];
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(DarajaTransaction::class, 'daraja_transaction_id');
    }

    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function matchedCustomer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'matched_customer_id');
    }

    public function matchedLoan(): BelongsTo
    {
        return $this->belongsTo(Loan::class, 'matched_loan_id');
    }
}
