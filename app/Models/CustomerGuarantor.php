<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerGuarantor extends Model
{
    protected $fillable = [
        'customer_id',
        'guarantor_customer_id',
        'full_name',
        'national_id',
        'phone',
        'relationship',
        'address',
        'status',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function registeredGuarantor(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class,
            'guarantor_customer_id'
        );
    }
}