<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerBusiness extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'customer_id',
        'business_name',
        'business_type',
        'business_category',
        'registration_number',
        'ownership_type',
        'owner_position',
        'number_of_owners',
        'nature_of_business',
        'products_services',
        'established_date',
        'county',
        'sub_county',
        'ward',
        'village',
        'estate',
        'physical_address',
        'business_phone',
        'business_email',
        'monthly_sales',
        'monthly_expenses',
        'monthly_profit',
        'number_of_employees',
        'permanent_employees',
        'casual_employees',
        'premises_type',
        'monthly_rent',
        'landlord_name',
        'landlord_phone',
        'business_permit_number',
        'permit_expiry_date',
        'business_description',
        'business_photo',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'established_date' => 'date',
            'permit_expiry_date' => 'date',
            'monthly_sales' => 'decimal:2',
            'monthly_expenses' => 'decimal:2',
            'monthly_profit' => 'decimal:2',
            'monthly_rent' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
