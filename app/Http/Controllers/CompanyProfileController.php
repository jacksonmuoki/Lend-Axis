<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CompanyProfileController extends Controller
{
    public function update(Request $request)
    {
        abort_unless(
            $request->user()->can('manage settings'),
            403
        );

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'trading_name' => ['nullable', 'string', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:255'],
            'tax_pin' => ['nullable', 'string', 'max:255'],
            'business_type' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],

            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'alternative_phone' => ['nullable', 'string', 'max:30'],
            'website' => ['nullable', 'url', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],

            'country' => ['required', 'string', 'max:100'],
            'county' => ['nullable', 'string', 'max:100'],
            'town' => ['nullable', 'string', 'max:100'],
            'physical_address' => ['nullable', 'string', 'max:255'],
            'postal_address' => ['nullable', 'string', 'max:255'],

            'currency' => ['required', Rule::in(['KES'])],
            'timezone' => ['required', 'timezone'],
            'date_format' => ['required', Rule::in(['d/m/Y', 'Y-m-d', 'd M Y'])],
            'financial_year_start' => ['required', 'date_format:m-d'],

            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $profile = CompanyProfile::firstOrCreate(
            [],
            [
                'company_name' => 'LendAxis',
                'country' => 'Kenya',
                'currency' => 'KES',
                'timezone' => 'Africa/Nairobi',
                'date_format' => 'd/m/Y',
                'financial_year_start' => '01-01',
                'is_active' => true,
            ]
        );

        if ($request->hasFile('logo')) {
            $newLogo = $request->file('logo')->store(
                'company',
                'public'
            );

            $oldLogo = $profile->logo;

            $validated['logo'] = $newLogo;

            $profile->update($validated);

            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
        } else {
            unset($validated['logo']);
            $profile->update($validated);
        }

        return redirect()
            ->route('settings.index')
            ->with('success', 'Company profile updated successfully.');
    }
}
