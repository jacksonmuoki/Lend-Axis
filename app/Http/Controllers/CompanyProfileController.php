<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CompanyProfileController extends Controller
{
    public function edit(): View
    {
        $profile = CompanyProfile::first();

        return view('company-profile.edit', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = CompanyProfile::first();

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'trading_name' => ['nullable', 'string', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:100'],
            'tax_pin' => ['nullable', 'string', 'max:100'],
            'business_type' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],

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

            'currency' => ['required', 'string', 'max:10'],
            'timezone' => ['required', 'timezone'],
            'date_format' => [
                'required',
                Rule::in(['d/m/Y', 'Y-m-d', 'm/d/Y']),
            ],
            'financial_year_start' => [
                'required',
                'date_format:d-m',
            ],

            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ]);

        unset($validated['logo']);

        if ($request->hasFile('logo')) {
            if ($profile?->logo) {
                Storage::disk('public')->delete($profile->logo);
            }

            $validated['logo'] = $request->file('logo')
                ->store('company/logos', 'public');
        }

        if (!$profile) {
            $profile = CompanyProfile::create($validated);
        } else {
            $profile->update($validated);
        }

        return redirect()
            ->route('company-profile.edit')
            ->with('success', 'Company profile updated successfully.');
    }
}
