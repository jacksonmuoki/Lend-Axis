<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Guarantor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class GuarantorController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Permissions and organisation access
    |--------------------------------------------------------------------------
    */

    private function isGlobalAdmin(User $user): bool
    {
        return $user->hasAnyRole([
            'super_admin',
            'operations_manager',
        ]);
    }

    private function authorizePermission(string $permission): void
    {
        abort_unless(auth()->user()->can($permission), 403);
    }

    /**
     * Return customers within the signed-in user's organisation scope.
     */
    private function accessibleCustomers(User $user)
    {
        $query = Customer::query();

        if ($this->isGlobalAdmin($user)) {
            return $query;
        }

        if ($user->hasRole('regional_manager')) {
            if (!$user->region_id) {
                return $query->whereRaw('1 = 0');
            }

            return $query->whereHas('branch.area', function ($q) use ($user) {
                $q->where('region_id', $user->region_id);
            });
        }

        if ($user->hasRole('area_manager')) {
            if (!$user->area_id) {
                return $query->whereRaw('1 = 0');
            }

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

    /**
     * Return guarantors whose principal customer is accessible.
     */
    private function accessibleGuarantors(User $user)
    {
        $customerIds = $this->accessibleCustomers($user)
            ->select('customers.id');

        return Guarantor::query()
            ->with([
                'customer.branch',
                'customer.loanOfficer',
                'registeredGuarantor',
                'createdBy',
                'approvedBy',
                'rejectedBy',
            ])
            ->whereIn('customer_id', $customerIds);
    }

    /**
     * Find a customer within the signed-in user's permitted scope.
     */
    private function findAccessibleCustomer(
        User $user,
        int $customerId
    ): Customer {
        $customer = $this->accessibleCustomers($user)
            ->find($customerId);

        if (!$customer) {
            throw ValidationException::withMessages([
                'customer_id' => 'The selected customer is outside your permitted organisation scope.',
            ]);
        }

        return $customer;
    }

    /*
    |--------------------------------------------------------------------------
    | Direct guarantor record checks
    |--------------------------------------------------------------------------
    */

    /**
     * Add the actual Guarantor table record count to customers.
     */
    private function addGuarantorCount($query)
    {
        return $query->addSelect([
            'guarantors_count' => Guarantor::query()
                ->selectRaw('COUNT(*)')
                ->whereColumn(
                    'guarantors.customer_id',
                    'customers.id'
                ),
        ]);
    }

    /**
     * Customers who have at least one guarantor record.
     */
    private function hasGuarantorRecords($query)
    {
        $guarantorQuery = Guarantor::query()
            ->selectRaw('1')
            ->whereColumn(
                'guarantors.customer_id',
                'customers.id'
            );

        return $query->whereExists($guarantorQuery->toBase());
    }

    /**
     * Customers who do not have any guarantor records.
     */
    private function hasNoGuarantorRecords($query)
    {
        $guarantorQuery = Guarantor::query()
            ->selectRaw('1')
            ->whereColumn(
                'guarantors.customer_id',
                'customers.id'
            );

        return $query->whereNotExists($guarantorQuery->toBase());
    }

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    private function validationRules(): array
    {
        return [
            'customer_id' => [
                'required',
                'integer',
                'exists:customers,id',
            ],

            'registered_guarantor_id' => [
                'nullable',
                'integer',
                'exists:customers,id',
                'different:customer_id',
            ],

            'full_name' => [
                'required',
                'string',
                'max:150',
            ],

            'national_id' => [
                'nullable',
                'string',
                'max:100',
            ],

            'phone' => [
                'required',
                'string',
                'max:30',
            ],

            'alternative_phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'relationship' => [
                'nullable',
                'string',
                'max:100',
            ],

            'county' => [
                'nullable',
                'string',
                'max:100',
            ],

            'sub_county' => [
                'nullable',
                'string',
                'max:100',
            ],

            'ward' => [
                'nullable',
                'string',
                'max:100',
            ],

            'village' => [
                'nullable',
                'string',
                'max:100',
            ],

            'physical_address' => [
                'nullable',
                'string',
            ],

            'occupation' => [
                'nullable',
                'string',
                'max:150',
            ],

            'employer_name' => [
                'nullable',
                'string',
                'max:150',
            ],

            'monthly_income' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'guarantee_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ];
    }

    /**
     * Ensure a registered guarantor is also within the user's scope.
     */
    private function validateRegisteredGuarantor(
        User $user,
        array $data
    ): void {
        if (empty($data['registered_guarantor_id'])) {
            return;
        }

        $registeredCustomer = $this->findAccessibleCustomer(
            $user,
            (int) $data['registered_guarantor_id']
        );

        if ((int) $registeredCustomer->id === (int) $data['customer_id']) {
            throw ValidationException::withMessages([
                'registered_guarantor_id' => 'A customer cannot guarantee their own loan.',
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Customer-first guarantor directory
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->authorizePermission('view guarantors');

        $user = $request->user();

        $filter = $request->input('filter', 'without');

        if (!in_array($filter, ['without', 'with', 'all'], true)) {
            $filter = 'without';
        }

        /*
         * IMPORTANT:
         * Load guarantorRecords, which is the relationship to the actual
         * Guarantor model, rather than the legacy CustomerGuarantor model.
         */
        $query = $this->accessibleCustomers($user)
            ->with([
                'branch',
                'loanOfficer',
                'guarantorRecords' => function ($q) {
                    $q->with([
                        'registeredGuarantor',
                        'createdBy',
                        'approvedBy',
                        'rejectedBy',
                    ])->latest();
                },
            ]);

        $this->addGuarantorCount($query);

        if ($filter === 'without') {
            $this->hasNoGuarantorRecords($query);
        } elseif ($filter === 'with') {
            $this->hasGuarantorRecords($query);
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('customer_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('national_id', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        /*
         * Directory statistics use the actual Guarantor table.
         */
        $baseQuery = $this->accessibleCustomers($user);

        $totalCustomers = (clone $baseQuery)->count();

        $customersWithGuarantors = clone $baseQuery;
        $this->hasGuarantorRecords($customersWithGuarantors);

        $customersWithoutGuarantors = clone $baseQuery;
        $this->hasNoGuarantorRecords($customersWithoutGuarantors);

        $stats = [
            'total' => $totalCustomers,
            'without' => $customersWithoutGuarantors->count(),
            'with' => $customersWithGuarantors->count(),
        ];

        return view('guarantors.index', compact(
            'customers',
            'stats',
            'filter'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Registration form
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $this->authorizePermission('create guarantors');

        $user = $request->user();

        $customers = $this->accessibleCustomers($user)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $selectedCustomer = null;

        if ($request->filled('customer_id')) {
            $selectedCustomer = $this->findAccessibleCustomer(
                $user,
                $request->integer('customer_id')
            );
        }

        return view('guarantors.create', compact(
            'customers',
            'selectedCustomer'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Register guarantor
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->authorizePermission('create guarantors');

        $user = $request->user();

        $data = $request->validate($this->validationRules());

        $this->findAccessibleCustomer(
            $user,
            (int) $data['customer_id']
        );

        $this->validateRegisteredGuarantor($user, $data);

        $guarantor = DB::transaction(function () use ($data, $user) {
            return Guarantor::create([
                ...$data,
                'monthly_income' => $data['monthly_income'] ?? 0,
                'guarantee_amount' => $data['guarantee_amount'] ?? 0,
                'status' => 'pending',
                'created_by' => $user->id,
            ]);
        });

        return redirect()
            ->route('guarantors.show', $guarantor)
            ->with('success', 'Guarantor registered successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | View all guarantors for the selected customer's records
    |--------------------------------------------------------------------------
    */

    public function show(
        Request $request,
        Guarantor $guarantor
    ) {
        $this->authorizePermission('view guarantors');

        $user = $request->user();

        $guarantor = $this->accessibleGuarantors($user)
            ->findOrFail($guarantor->id);

        /*
         * Display all guarantors belonging to the same principal customer.
         */
        $guarantors = $this->accessibleGuarantors($user)
            ->where('customer_id', $guarantor->customer_id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('guarantors.show', compact(
            'guarantor',
            'guarantors'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Edit guarantor
    |--------------------------------------------------------------------------
    */

    public function edit(
        Request $request,
        Guarantor $guarantor
    ) {
        $this->authorizePermission('edit guarantors');

        $user = $request->user();

        $guarantor = $this->accessibleGuarantors($user)
            ->findOrFail($guarantor->id);

        $customers = $this->accessibleCustomers($user)
            ->where('is_active', true)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return view('guarantors.edit', compact(
            'guarantor',
            'customers'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Update guarantor
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Guarantor $guarantor
    ) {
        $this->authorizePermission('edit guarantors');

        $user = $request->user();

        $guarantor = $this->accessibleGuarantors($user)
            ->findOrFail($guarantor->id);

        $data = $request->validate($this->validationRules());

        $this->findAccessibleCustomer(
            $user,
            (int) $data['customer_id']
        );

        $this->validateRegisteredGuarantor($user, $data);

        DB::transaction(function () use ($guarantor, $data) {
            $guarantor->update([
                ...$data,
                'monthly_income' => $data['monthly_income'] ?? 0,
                'guarantee_amount' => $data['guarantee_amount'] ?? 0,
            ]);
        });

        return redirect()
            ->route('guarantors.show', $guarantor)
            ->with('success', 'Guarantor details updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Change guarantor status
    |--------------------------------------------------------------------------
    */

    public function updateStatus(
        Request $request,
        Guarantor $guarantor
    ) {
        $this->authorizePermission('edit guarantors');

        $user = $request->user();

        $guarantor = $this->accessibleGuarantors($user)
            ->findOrFail($guarantor->id);

        $data = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'active',
                    'rejected',
                    'released',
                ]),
            ],
        ]);

        $guarantor->update([
            'status' => $data['status'],
        ]);

        return back()->with(
            'success',
            'Guarantor status updated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete guarantor
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Request $request,
        Guarantor $guarantor
    ) {
        $this->authorizePermission('delete guarantors');

        $user = $request->user();

        $guarantor = $this->accessibleGuarantors($user)
            ->findOrFail($guarantor->id);

        if ($guarantor->status === 'active') {
            throw ValidationException::withMessages([
                'guarantor' => 'An active guarantor cannot be deleted. Release the guarantee first.',
            ]);
        }

        $customerId = $guarantor->customer_id;

        $guarantor->delete();

        /*
         * Return to the remaining guarantor group if records remain.
         * Otherwise return to the customer directory.
         */
        $remainingGuarantor = $this->accessibleGuarantors($user)
            ->where('customer_id', $customerId)
            ->latest()
            ->first();

        if ($remainingGuarantor) {
            return redirect()
                ->route('guarantors.show', $remainingGuarantor)
                ->with('success', 'Guarantor record deleted successfully.');
        }

        return redirect()
            ->route('guarantors.index', [
                'filter' => 'without',
            ])
            ->with('success', 'Guarantor record deleted successfully.');
    }
}
