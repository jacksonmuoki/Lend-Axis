<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CustomerController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Organisation access
    |--------------------------------------------------------------------------
    */

    private function isGlobalAdmin(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'operations_manager']);
    }

    private function canSelectBranch(User $user): bool
    {
        return $this->isGlobalAdmin($user)
            || $user->hasAnyRole(['regional_manager', 'area_manager']);
    }

    private function branchQuery(User $user)
    {
        $query = Branch::query()->where('is_active', true);

        if ($this->isGlobalAdmin($user)) {
            return $query;
        }

        if ($user->hasRole('regional_manager')) {
            return $query->whereHas('area', function ($q) use ($user) {
                $q->where('region_id', $user->region_id);
            });
        }

        if ($user->hasRole('area_manager')) {
            return $query->where('area_id', $user->area_id);
        }

        return $query->whereKey($user->branch_id);
    }

    private function accessibleCustomers(User $user)
    {
        $query = Customer::query()->with([
            'branch',
            'loanOfficer',
        ]);

        if ($this->isGlobalAdmin($user)) {
            return $query;
        }

        if ($user->hasRole('regional_manager')) {
            return $query->whereHas('branch.area', function ($q) use ($user) {
                $q->where('region_id', $user->region_id);
            });
        }

        if ($user->hasRole('area_manager')) {
            return $query->whereHas('branch', function ($q) use ($user) {
                $q->where('area_id', $user->area_id);
            });
        }

        if (!$user->branch_id) {
            return $query->whereRaw('1 = 0');
        }

        $query->where('branch_id', $user->branch_id);

        if ($user->hasRole('loan_officer')) {
            $query->where('loan_officer_id', $user->id);
        }

        return $query;
    }

    private function assignBranch(User $user, ?int $requestedBranchId = null): Branch
    {
        if ($this->canSelectBranch($user)) {
            if (!$requestedBranchId) {
                throw ValidationException::withMessages([
                    'branch_id' => 'Please select a branch.',
                ]);
            }

            return $this->branchQuery($user)->findOrFail($requestedBranchId);
        }

        if (!$user->branch_id) {
            throw ValidationException::withMessages([
                'branch_id' => 'Your account has no assigned branch. Contact your administrator.',
            ]);
        }

        return $this->branchQuery($user)->findOrFail($user->branch_id);
    }

    private function authorizePermission(string $permission): void
    {
        abort_unless(auth()->user()->can($permission), 403);
    }

    /*
    |--------------------------------------------------------------------------
    | Loan officer assignment
    |--------------------------------------------------------------------------
    */

    private function loanOfficerFor(
        User $user,
        Branch $branch,
        ?int $requestedOfficerId = null
    ): ?User {
        if ($user->hasRole('loan_officer')) {
            if ((int) $user->branch_id !== (int) $branch->id) {
                throw ValidationException::withMessages([
                    'branch_id' => 'You can only register customers in your assigned branch.',
                ]);
            }

            return $user;
        }

        if (!$requestedOfficerId) {
            return null;
        }

        return User::role('loan_officer')
            ->where('is_active', true)
            ->where('branch_id', $branch->id)
            ->findOrFail($requestedOfficerId);
    }

    private function loanOfficerOptions(User $user, ?int $branchId = null)
    {
        $query = User::role('loan_officer')
            ->where('is_active', true);

        if ($branchId) {
            $query->where('branch_id', $branchId);
        } elseif (!$this->isGlobalAdmin($user)) {
            if ($user->hasAnyRole(['regional_manager', 'area_manager'])) {
                $branchIds = $this->branchQuery($user)->pluck('id');
                $query->whereIn('branch_id', $branchIds);
            } else {
                $query->where('branch_id', $user->branch_id);
            }
        }

        return $query->orderBy('name')->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    private function customerRules(?Customer $customer = null): array
    {
        // Company-wide uniqueness: no branch restriction is applied.
        $uniquePhone = Rule::unique('customers', 'phone');
        $uniqueNationalId = Rule::unique('customers', 'national_id');
        $uniquePassport = Rule::unique('customers', 'passport_number');

        if ($customer) {
            $uniquePhone->ignore($customer->id);
            $uniqueNationalId->ignore($customer->id);
            $uniquePassport->ignore($customer->id);
        }

        return [
            'national_id' => [
                'nullable',
                'string',
                'max:100',
                $uniqueNationalId,
            ],

            'passport_number' => [
                'nullable',
                'string',
                'max:100',
                $uniquePassport,
            ],

            // KRA PIN is validated but is NOT required to be unique.
            'kra_pin' => [
                'nullable',
                'string',
                'max:50',
            ],

            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'marital_status' => ['nullable', 'string', 'max:30'],

            'phone' => [
                'required',
                'string',
                'max:30',
                $uniquePhone,
            ],

            'alternative_phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],

            'county' => ['nullable', 'string', 'max:100'],
            'sub_county' => ['nullable', 'string', 'max:100'],
            'ward' => ['nullable', 'string', 'max:100'],
            'village' => ['nullable', 'string', 'max:100'],
            'estate' => ['nullable', 'string', 'max:100'],
            'physical_address' => ['nullable', 'string'],
            'postal_address' => ['nullable', 'string', 'max:100'],

            'employment_status' => ['nullable', 'string', 'max:100'],
            'occupation' => ['nullable', 'string', 'max:150'],
            'employer_name' => ['nullable', 'string', 'max:150'],
            'business_name' => ['nullable', 'string', 'max:150'],
            'business_type' => ['nullable', 'string', 'max:100'],
            'monthly_income' => ['nullable', 'numeric', 'min:0'],
            'monthly_expenses' => ['nullable', 'numeric', 'min:0'],
            'loan_limit' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],
            'work_address' => ['nullable', 'string'],

            'next_of_kin_name' => ['nullable', 'string', 'max:150'],
            'next_of_kin_relationship' => ['nullable', 'string', 'max:100'],
            'next_of_kin_phone' => ['nullable', 'string', 'max:30'],
            'next_of_kin_id_number' => ['nullable', 'string', 'max:100'],
            'next_of_kin_address' => ['nullable', 'string'],

            'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
            'loan_officer_id' => ['nullable', 'integer', 'exists:users,id'],

            'businesses' => ['sometimes', 'nullable', 'array'],
            'businesses.*.id' => ['nullable', 'integer'],
            'businesses.*.business_name' => ['required', 'string', 'max:150'],
            'businesses.*.business_type' => ['nullable', 'string', 'max:100'],
            'businesses.*.business_category' => ['nullable', 'string', 'max:100'],
            'businesses.*.registration_number' => ['nullable', 'string', 'max:100'],
            'businesses.*.ownership_type' => ['nullable', 'string', 'max:100'],
            'businesses.*.owner_position' => ['nullable', 'string', 'max:100'],
            'businesses.*.number_of_owners' => ['nullable', 'integer', 'min:1'],
            'businesses.*.nature_of_business' => ['nullable', 'string'],
            'businesses.*.products_services' => ['nullable', 'string'],
            'businesses.*.established_date' => ['nullable', 'date'],

            'businesses.*.county' => ['nullable', 'string', 'max:100'],
            'businesses.*.sub_county' => ['nullable', 'string', 'max:100'],
            'businesses.*.ward' => ['nullable', 'string', 'max:100'],
            'businesses.*.village' => ['nullable', 'string', 'max:100'],
            'businesses.*.estate' => ['nullable', 'string', 'max:100'],
            'businesses.*.physical_address' => ['nullable', 'string'],

            'businesses.*.business_phone' => ['nullable', 'string', 'max:30'],
            'businesses.*.business_email' => ['nullable', 'email', 'max:255'],

            'businesses.*.monthly_sales' => ['nullable', 'numeric', 'min:0'],
            'businesses.*.monthly_expenses' => ['nullable', 'numeric', 'min:0'],
            'businesses.*.number_of_employees' => ['nullable', 'integer', 'min:0'],
            'businesses.*.permanent_employees' => ['nullable', 'integer', 'min:0'],
            'businesses.*.casual_employees' => ['nullable', 'integer', 'min:0'],

            'businesses.*.premises_type' => ['nullable', 'string', 'max:100'],
            'businesses.*.monthly_rent' => ['nullable', 'numeric', 'min:0'],
            'businesses.*.landlord_name' => ['nullable', 'string', 'max:150'],
            'businesses.*.landlord_phone' => ['nullable', 'string', 'max:30'],
            'businesses.*.business_permit_number' => ['nullable', 'string', 'max:100'],
            'businesses.*.permit_expiry_date' => ['nullable', 'date'],
            'businesses.*.business_description' => ['nullable', 'string'],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Business records
    |--------------------------------------------------------------------------
    */

    private function saveBusinesses(Customer $customer, array $businesses): void
    {
        $numericFields = [
            'monthly_sales',
            'monthly_expenses',
            'number_of_owners',
            'number_of_employees',
            'permanent_employees',
            'casual_employees',
            'monthly_rent',
        ];

        $allowedFields = [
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
        ];

        foreach ($businesses as $businessData) {
            if (!filled($businessData['business_name'] ?? null)) {
                continue;
            }

            $businessId = $businessData['id'] ?? null;

            if ($businessId) {
                $business = $customer->businesses()
                    ->whereKey($businessId)
                    ->first();

                if (!$business) {
                    throw ValidationException::withMessages([
                        'businesses' => 'One of the selected business records does not belong to this customer.',
                    ]);
                }
            } else {
                $business = $customer->businesses()->getRelated()->newInstance();
            }

            $attributes = collect($businessData)
                ->only($allowedFields)
                ->all();

            foreach ($numericFields as $field) {
                $attributes[$field] = (float) ($attributes[$field] ?? 0);
            }

            $attributes['monthly_profit'] =
                $attributes['monthly_sales'] - $attributes['monthly_expenses'];

            if ($businessId) {
                $business->fill($attributes);
                $business->save();
            } else {
                $customer->businesses()->create($attributes);
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Customer directory
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->authorizePermission('view customers');

        $user = $request->user();
        $query = $this->accessibleCustomers($user);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('customer_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('national_id', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('branch_id') && $this->canSelectBranch($user)) {
            $branch = $this->branchQuery($user)
                ->findOrFail($request->integer('branch_id'));

            $query->where('branch_id', $branch->id);
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        $statsQuery = $this->accessibleCustomers($user);

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'active' => (clone $statsQuery)->where('is_active', true)->count(),
            'inactive' => (clone $statsQuery)->where('is_active', false)->count(),
            'blacklisted' => (clone $statsQuery)->where('blacklisted', true)->count(),
        ];

        $branches = $this->branchQuery($user)->orderBy('name')->get();

        return view('customers.index', compact(
            'customers',
            'stats',
            'branches'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Create customer
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $this->authorizePermission('create customers');

        $user = $request->user();

        $branches = $this->branchQuery($user)
            ->orderBy('name')
            ->get();

        $loanOfficers = $this->loanOfficerOptions($user);

        return view('customers.create', compact(
            'branches',
            'loanOfficers'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Store customer
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->authorizePermission('create customers');

        $user = $request->user();

        $data = $request->validate($this->customerRules());

        $branch = $this->assignBranch(
            $user,
            $this->canSelectBranch($user)
                ? ($request->integer('branch_id') ?: null)
                : null
        );

        $loanOfficer = $this->loanOfficerFor(
            $user,
            $branch,
            $request->integer('loan_officer_id') ?: null
        );

        $customer = DB::transaction(function () use (
            $data,
            $branch,
            $user,
            $loanOfficer
        ) {
            $customerData = collect($data)
                ->except(['businesses', 'branch_id', 'loan_officer_id'])
                ->all();

            // Never accept approval or active status from the registration form.
            unset(
                $customerData['status'],
                $customerData['is_active'],
                $customerData['approval_status'],
                $customerData['approved_by'],
                $customerData['approved_at'],
                $customerData['rejected_by'],
                $customerData['rejected_at'],
                $customerData['rejection_reason'],
                $customerData['blacklisted']
            );

            $customer = Customer::create([
                ...$customerData,
                'customer_number' => $this->generateCustomerNumber(),
                'branch_id' => $branch->id,
                'loan_officer_id' => $loanOfficer?->id,
                'created_by' => $user->id,

                // Registration and approval are separate from loan activity.
                'approval_status' => 'pending',
                'status' => 'inactive',
                'is_active' => false,
                'blacklisted' => false,
            ]);

            $this->saveBusinesses(
                $customer,
                $data['businesses'] ?? []
            );

            return $customer;
        });

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Customer registered successfully and submitted for Branch Manager approval.');
    }

    /*
    |--------------------------------------------------------------------------
    | Customer number generation
    |--------------------------------------------------------------------------
    */

    private function generateCustomerNumber(): string
    {
        $lastCustomer = Customer::query()
            ->whereRaw("customer_number REGEXP '^[0-9]{6}$'")
            ->lockForUpdate()
            ->orderByRaw('CAST(customer_number AS UNSIGNED) DESC')
            ->first();

        $nextNumber = $lastCustomer
            ? ((int) $lastCustomer->customer_number + 1)
            : 1;

        if ($nextNumber > 999999) {
            throw new \RuntimeException(
                'Customer number limit reached. No more six-digit customer numbers are available.'
            );
        }

        return str_pad((string) $nextNumber, 6, '0', STR_PAD_LEFT);
    }

    /*
    |--------------------------------------------------------------------------
    | View customer
    |--------------------------------------------------------------------------
    */

    public function show(Request $request, Customer $customer)
    {
        $this->authorizePermission('view customers');

        $customer = $this->accessibleCustomers($request->user())
            ->with([
                'businesses',
                'documents',
                'addresses',
                'employments',
                'nextOfKin',
                'guarantors.registeredGuarantor',
            ])
            ->findOrFail($customer->id);

        return view('customers.show', compact('customer'));
    }

    /*
    |--------------------------------------------------------------------------
    | Edit customer
    |--------------------------------------------------------------------------
    */

    public function edit(Request $request, Customer $customer)
    {
        $this->authorizePermission('edit customers');

        $user = $request->user();

        $customer = $this->accessibleCustomers($user)
            ->with('businesses')
            ->findOrFail($customer->id);

        $branches = $this->branchQuery($user)
            ->orderBy('name')
            ->get();

        $loanOfficers = $this->loanOfficerOptions(
            $user,
            $customer->branch_id
        );

        return view('customers.edit', compact(
            'customer',
            'branches',
            'loanOfficers'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Update customer
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Customer $customer)
    {
        $this->authorizePermission('edit customers');

        $user = $request->user();

        $customer = $this->accessibleCustomers($user)
            ->findOrFail($customer->id);

        $data = $request->validate($this->customerRules($customer));

        DB::transaction(function () use ($customer, $data) {
            $customerData = collect($data)
                ->except(['businesses', 'branch_id', 'loan_officer_id'])
                ->all();

            // Protect workflow-controlled fields from form submissions.
            unset(
                $customerData['status'],
                $customerData['is_active'],
                $customerData['approval_status'],
                $customerData['approved_by'],
                $customerData['approved_at'],
                $customerData['rejected_by'],
                $customerData['rejected_at'],
                $customerData['rejection_reason'],
                $customerData['blacklisted']
            );

            $customer->update($customerData);

            if (array_key_exists('businesses', $data)) {
                $this->saveBusinesses(
                    $customer,
                    $data['businesses'] ?? []
                );
            }
        });

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Customer and business information updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Customer activation
    |--------------------------------------------------------------------------
    | Customer activation will be controlled by the loan lifecycle.
    | This endpoint can deactivate but cannot manually activate a customer.
    */

    public function toggle(Request $request, Customer $customer)
    {
        $this->authorizePermission('edit customers');

        $customer = $this->accessibleCustomers($request->user())
            ->findOrFail($customer->id);

        if (!$customer->is_active) {
            throw ValidationException::withMessages([
                'status' => 'Customer activation is controlled by the loan lifecycle. A customer cannot be manually activated.',
            ]);
        }

        $customer->forceFill([
            'is_active' => false,
            'status' => 'inactive',
        ])->save();

        return back()->with('success', 'Customer deactivated successfully.');
    }
}
