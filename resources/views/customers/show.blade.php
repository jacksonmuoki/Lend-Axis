
@extends('layouts.app')

@section('title', 'Customer Profile')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm app-muted mb-2">
                <a href="{{ route('customers.index') }}" class="hover:underline">Customers</a>
                <span>/</span>
                <span>{{ $customer->customer_number }}</span>
            </div>
            <h1 class="text-2xl font-extrabold">Customer profile</h1>
            <p class="app-muted text-sm mt-1">Complete customer information and business profile.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('customers.index') }}"
               class="rounded-xl border px-4 py-3 text-sm font-bold"
               style="border-color:var(--line)">Back</a>

            @can('edit customers')
                <a href="{{ route('customers.edit', $customer) }}"
                   class="rounded-xl bg-navy-700 hover:bg-navy-800 text-white px-5 py-3 text-sm font-bold inline-flex items-center gap-2">
                    <i data-lucide="pencil" class="w-4 h-4"></i>
                    Edit customer
                </a>
            @endcan
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 text-green-800 p-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <section class="app-card p-5 sm:p-7">
        <div class="flex flex-col md:flex-row md:items-center gap-5">
            <div class="h-20 w-20 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center text-2xl font-extrabold">
                {{ strtoupper(substr($customer->first_name, 0, 1).substr($customer->last_name, 0, 1)) }}
            </div>

            <div class="flex-1">
                <h2 class="text-2xl font-extrabold">{{ $customer->full_name }}</h2>
                <p class="app-muted text-sm mt-1">{{ $customer->customer_number }}</p>
                <div class="flex flex-wrap items-center gap-2 mt-3">
                    @if($customer->blacklisted)
                        <span class="rounded-full bg-red-100 text-red-700 px-3 py-1 text-xs font-bold">Blacklisted</span>
                    @elseif($customer->is_active)
                        <span class="rounded-full bg-green-100 text-green-700 px-3 py-1 text-xs font-bold">Active</span>
                    @else
                        <span class="rounded-full bg-gray-100 text-gray-700 px-3 py-1 text-xs font-bold">Inactive</span>
                    @endif
                    <span class="rounded-full px-3 py-1 text-xs font-bold"
                          style="background:var(--bg);color:var(--muted)">
                        {{ ucfirst($customer->status) }}
                    </span>
                </div>
            </div>

            <div class="md:text-right">
                <p class="app-muted text-xs">Registered on</p>
                <p class="font-bold">{{ $customer->created_at?->format('d M Y') }}</p>
                <p class="app-muted text-xs mt-2">Branch</p>
                <p class="font-bold">{{ $customer->branch?->name ?? 'Not assigned' }}</p>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <section class="app-card p-5 lg:col-span-2 space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="font-extrabold text-lg">Personal information</h2>
                <i data-lucide="user-round" class="w-5 h-5 app-muted"></i>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5">
                @foreach([
                    'First name'=>$customer->first_name,
                    'Middle name'=>$customer->middle_name,
                    'Last name'=>$customer->last_name,
                    'Gender'=>$customer->gender ? ucfirst($customer->gender) : null,
                    'Date of birth'=>$customer->date_of_birth?->format('d M Y'),
                    'Marital status'=>$customer->marital_status ? ucfirst($customer->marital_status) : null,
                    'National ID'=>$customer->national_id,
                    'Identification type'=>$customer->national_id_type,
                    'Passport number'=>$customer->passport_number,
                    'KRA PIN'=>$customer->kra_pin,
                ] as $label=>$value)
                    <div>
                        <p class="app-muted text-xs mb-1">{{ $label }}</p>
                        <p class="font-semibold break-words">{{ filled($value) ? $value : '—' }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="app-card p-5 space-y-5">
            <h2 class="font-extrabold text-lg">Contact information</h2>
            @foreach([
                'Primary phone'=>$customer->phone,
                'Alternative phone'=>$customer->alternative_phone,
                'Email'=>$customer->email,
                'County'=>$customer->county,
                'Sub-county'=>$customer->sub_county,
                'Ward'=>$customer->ward,
                'Village'=>$customer->village,
                'Estate'=>$customer->estate,
                'Postal address'=>$customer->postal_address,
                'Physical address'=>$customer->physical_address,
            ] as $label=>$value)
                <div>
                    <p class="app-muted text-xs mb-1">{{ $label }}</p>
                    <p class="font-semibold text-sm break-words">{{ filled($value) ? $value : '—' }}</p>
                </div>
            @endforeach
        </section>
    </div>

    <section class="app-card p-5 sm:p-6 space-y-5">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-lg">Employment information</h2>
                <p class="app-muted text-sm">Current employment and income profile</p>
            </div>
            <i data-lucide="briefcase-business" class="w-5 h-5 app-muted"></i>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach([
                'Employment status'=>$customer->employment_status,
                'Occupation'=>$customer->occupation,
                'Employer'=>$customer->employer_name,
                'Monthly income'=>'KES '.number_format((float)$customer->monthly_income, 2),
                'Monthly expenses'=>'KES '.number_format((float)$customer->monthly_expenses, 2),
                'Work address'=>$customer->work_address,
            ] as $label=>$value)
                <div>
                    <p class="app-muted text-xs mb-1">{{ $label }}</p>
                    <p class="font-semibold">{{ filled($value) ? $value : '—' }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="app-card p-5 sm:p-6 space-y-5">
        <div>
            <h2 class="font-extrabold text-lg">Business portfolio</h2>
            <p class="app-muted text-sm">{{ $customer->businesses->count() }} registered business(es)</p>
        </div>

        @forelse($customer->businesses as $business)
            <div class="rounded-2xl border p-5 space-y-5" style="border-color:var(--line)">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h3 class="font-extrabold text-lg">{{ $business->business_name }}</h3>
                        <p class="app-muted text-sm">
                            {{ $business->business_category ?: 'Business' }}
                            @if($business->business_type)
                                · {{ ucfirst($business->business_type) }}
                            @endif
                        </p>
                    </div>
                    <span class="rounded-full bg-green-100 text-green-700 px-3 py-1 text-xs font-bold w-fit">
                        {{ $business->is_active ? 'Active business' : 'Inactive business' }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach([
                        'Registration number'=>$business->registration_number,
                        'Ownership'=>$business->ownership_type,
                        'Owner position'=>$business->owner_position,
                        'Number of owners'=>$business->number_of_owners,
                        'Established'=>$business->established_date?->format('d M Y'),
                        'Business phone'=>$business->business_phone,
                        'Business email'=>$business->business_email,
                        'Premises'=>$business->premises_type,
                        'Monthly sales'=>'KES '.number_format((float)$business->monthly_sales, 2),
                        'Monthly expenses'=>'KES '.number_format((float)$business->monthly_expenses, 2),
                        'Monthly profit'=>'KES '.number_format((float)$business->monthly_profit, 2),
                        'Monthly rent'=>'KES '.number_format((float)$business->monthly_rent, 2),
                        'Employees'=>$business->number_of_employees,
                        'Permanent employees'=>$business->permanent_employees,
                        'Casual employees'=>$business->casual_employees,
                        'Business permit'=>$business->business_permit_number,
                        'Permit expiry'=>$business->permit_expiry_date?->format('d M Y'),
                        'County'=>$business->county,
                        'Sub-county'=>$business->sub_county,
                        'Ward'=>$business->ward,
                        'Village'=>$business->village,
                        'Estate'=>$business->estate,
                    ] as $label=>$value)
                        <div>
                            <p class="app-muted text-xs mb-1">{{ $label }}</p>
                            <p class="font-semibold text-sm break-words">{{ filled($value) ? $value : '—' }}</p>
                        </div>
                    @endforeach
                </div>

                @if($business->physical_address)
                    <div>
                        <p class="app-muted text-xs mb-1">Business address</p>
                        <p class="font-semibold text-sm">{{ $business->physical_address }}</p>
                    </div>
                @endif

                @if($business->nature_of_business)
                    <div>
                        <p class="app-muted text-xs mb-1">Nature of business</p>
                        <p class="text-sm">{{ $business->nature_of_business }}</p>
                    </div>
                @endif

                @if($business->products_services)
                    <div>
                        <p class="app-muted text-xs mb-1">Products and services</p>
                        <p class="text-sm">{{ $business->products_services }}</p>
                    </div>
                @endif

                @if($business->business_description)
                    <div>
                        <p class="app-muted text-xs mb-1">Description</p>
                        <p class="text-sm">{{ $business->business_description }}</p>
                    </div>
                @endif
            </div>
        @empty
            <div class="rounded-xl p-8 text-center" style="background:var(--bg)">
                <i data-lucide="store" class="w-8 h-8 mx-auto app-muted"></i>
                <p class="font-bold mt-3">No business information</p>
                <p class="app-muted text-sm mt-1">No businesses have been registered for this customer.</p>
            </div>
        @endforelse
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <section class="app-card p-5 space-y-4">
            <h2 class="font-extrabold text-lg">Next of kin</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach([
                    'Full name'=>$customer->next_of_kin_name,
                    'Relationship'=>$customer->next_of_kin_relationship,
                    'Phone'=>$customer->next_of_kin_phone,
                    'National ID'=>$customer->next_of_kin_id_number,
                    'Address'=>$customer->next_of_kin_address,
                ] as $label=>$value)
                    <div>
                        <p class="app-muted text-xs mb-1">{{ $label }}</p>
                        <p class="font-semibold text-sm">{{ filled($value) ? $value : '—' }}</p>
                    </div>
                @endforeach
            </div>

            @if($customer->nextOfKin->isNotEmpty())
                <div class="border-t pt-4 space-y-3" style="border-color:var(--line)">
                    <h3 class="font-bold text-sm">Additional next of kin</h3>
                    @foreach($customer->nextOfKin as $kin)
                        <div class="text-sm">
                            <p class="font-bold">{{ $kin->full_name }}</p>
                            <p class="app-muted">{{ $kin->relationship }} · {{ $kin->phone }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="app-card p-5 space-y-4">
            <h2 class="font-extrabold text-lg">Customer assignment</h2>
            @foreach([
                'Customer number'=>$customer->customer_number,
                'Branch'=>$customer->branch?->name,
                'Loan officer'=>$customer->loanOfficer?->name,
                'Registered by'=>$customer->createdBy?->name,
                'Registration date'=>$customer->created_at?->format('d M Y H:i'),
            ] as $label=>$value)
                <div class="flex items-start justify-between gap-4 text-sm">
                    <span class="app-muted">{{ $label }}</span>
                    <span class="font-semibold text-right">{{ filled($value) ? $value : '—' }}</span>
                </div>
            @endforeach
        </section>
    </div>

    <section class="app-card p-5 space-y-4">
        <h2 class="font-extrabold text-lg">Guarantors</h2>
        @forelse($customer->guarantors as $guarantor)
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b pb-3 last:border-0"
                 style="border-color:var(--line)">
                <div>
                    <p class="font-bold">{{ $guarantor->full_name }}</p>
                    <p class="app-muted text-sm">{{ $guarantor->relationship ?: 'Relationship not specified' }} · {{ $guarantor->phone }}</p>
                    @if($guarantor->registeredGuarantor)
                        <p class="text-xs text-blue-600 mt-1">
                            Registered customer: {{ $guarantor->registeredGuarantor->customer_number }}
                        </p>
                    @endif
                </div>
                <span class="rounded-full px-3 py-1 text-xs font-bold"
                      style="background:var(--bg)">{{ ucfirst($guarantor->status) }}</span>
            </div>
        @empty
            <p class="app-muted text-sm">No guarantors recorded.</p>
        @endforelse
    </section>

    <section class="app-card p-5 space-y-4">
        <h2 class="font-extrabold text-lg">Customer documents</h2>
        @forelse($customer->documents as $document)
            <div class="flex items-center justify-between gap-3 border-b pb-3 last:border-0"
                 style="border-color:var(--line)">
                <div class="flex items-center gap-3 min-w-0">
                    <i data-lucide="file-text" class="w-5 h-5 app-muted"></i>
                    <div class="min-w-0">
                        <p class="font-semibold text-sm truncate">{{ $document->document_name }}</p>
                        <p class="app-muted text-xs">{{ ucfirst(str_replace('_', ' ', $document->document_type)) }}</p>
                    </div>
                </div>
                <span class="app-muted text-xs">{{ $document->created_at?->format('d M Y') }}</span>
            </div>
        @empty
            <p class="app-muted text-sm">No documents have been uploaded.</p>
        @endforelse
    </section>

</div>
@endsection
