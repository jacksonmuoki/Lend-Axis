<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'company_name',
        'trading_name',
        'registration_number',
        'tax_pin',
        'business_type',
        'description',
        'logo',
        'email',
        'phone',
        'alternative_phone',
        'website',
        'contact_person',
        'country',
        'county',
        'town',
        'physical_address',
        'postal_address',
        'currency',
        'timezone',
        'date_format',
        'financial_year_start',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
