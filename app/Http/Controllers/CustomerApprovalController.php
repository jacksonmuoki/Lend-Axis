<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\SavingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CustomerApprovalController extends Controller
{
    private function isGlobalAdmin($user): bool
    {
        return $user->hasAnyRole([
            'super_admin',
            'operations_manager',
        ]);
    }

    private function authorizeApproval(Request $request, string $permission): void
    {
        $user = $request->user();

        abort_unless(
            $this->isGlobalAdmin($user) || $user->can($permission),
            403,
            'You are not authorized to perform this action.'
        );
    }

    /**
     * Customers visible to the current approval user.
     */
    private function accessibleCustomers($user)
    {
        $query = Customer::query()
            ->with([
                'branch',
                'loanOfficer',
                'createdBy',
            ])
            ->withCount([
                'guarantorRecords as guarantors_count',
                'guarantorRecords as active_guarantors_count' => function ($query) {
                    $query->where('status', 'active');
                },
            ]);

        if ($this->isGlobalAdmin($user)) {
            return $query;
        }

        if ($user->hasRole('regional_manager')) {
            abort_unless($user->region_id, 403);

            return $query->whereHas('branch.area', function ($areaQuery) use ($user) {
                $areaQuery->where('region_id', $user->region_id);
            });
        }

        if ($user->hasRole('area_manager')) {
            abort_unless($user->area_id, 403);

            return $query->whereHas('branch', function ($branchQuery) use ($user) {
                $branchQuery->where('area_id', $user->area_id);
            });
        }

        if ($user->hasRole('branch_manager')) {
            abort_unless($user->branch_id, 403);

            return $query->where('branch_id', $user->branch_id);
        }

        return $query->whereRaw('1 = 0');
    }

    /**
     * Approval dashboard.
     */
    public function index(Request $request)
    {
        $this->authorizeApproval($request, 'view customer approvals');

        $filter = $request->input('filter', 'pending');

        if (!in_array($filter, ['pending', 'approved', 'rejected', 'all'], true)) {
            $filter = 'pending';
        }

        $baseQuery = $this->accessibleCustomers($request->user());

        $stats = [
            'pending' => (clone $baseQuery)
                ->where('approval_status', 'pending')
                ->count(),

            'approved' => (clone $baseQuery)
                ->where('approval_status', 'approved')
                ->count(),

            'rejected' => (clone $baseQuery)
                ->where('approval_status', 'rejected')
                ->count(),
        ];

        $customersQuery = clone $baseQuery;

        if ($filter !== 'all') {
            $customersQuery->where('approval_status', $filter);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $customersQuery->where(function ($query) use ($search) {
                $query->where('customer_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('national_id', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $customersQuery
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('customers.approvals.index', compact(
            'customers',
            'stats',
            'filter'
        ));
    }

    /**
     * Approve customer and automatically open savings account.
     */
    public function approve(
        Request $request,
        Customer $customer,
        SavingsService $savingsService
    ) {
        $this->authorizeApproval($request, 'approve customers');

        $user = $request->user();

        $this->ensureCustomerAccessible($user, $customer);

        $account = DB::transaction(function () use (
            $customer,
            $user,
            $savingsService
        ) {
            $lockedCustomer = Customer::query()
                ->whereKey($customer->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedCustomer->approval_status !== 'pending') {
                throw ValidationException::withMessages([
                    'customer' => 'This customer has already been processed.',
                ]);
            }

            if ($lockedCustomer->created_by === $user->id) {
                throw ValidationException::withMessages([
                    'customer' => 'You cannot approve a customer you registered.',
                ]);
            }

            $hasActiveGuarantor = $lockedCustomer
                ->guarantorRecords()
                ->where('status', 'active')
                ->exists();

            if (!$hasActiveGuarantor) {
                throw ValidationException::withMessages([
                    'guarantor' => 'This customer cannot be approved because they do not have an active guarantor.',
                ]);
            }

            $lockedCustomer->forceFill([
                'approval_status' => 'approved',
                'approved_by' => $user->id,
                'approved_at' => now(),

                'rejected_by' => null,
                'rejected_at' => null,
                'rejection_reason' => null,

                // Approval does not mean the customer has a loan.
                'status' => 'inactive',
            ])->save();

            // Automatically open the customer's savings account.
            // This happens within the same database transaction.
            return $savingsService->openAccount(
                $lockedCustomer,
                $user->id
            );
        });

        return back()->with(
            'success',
            'Customer approved successfully. Savings account ' .
            $account->account_number .
            ' has been opened.'
        );
    }

    /**
     * Reject customer registration.
     */
    public function reject(Request $request, Customer $customer)
    {
        $this->authorizeApproval($request, 'reject customers');

        $data = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
        ]);

        $user = $request->user();

        $this->ensureCustomerAccessible($user, $customer);

        DB::transaction(function () use ($customer, $user, $data) {
            $lockedCustomer = Customer::query()
                ->whereKey($customer->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedCustomer->approval_status !== 'pending') {
                throw ValidationException::withMessages([
                    'customer' => 'Only pending customer registrations can be rejected.',
                ]);
            }

            if ($lockedCustomer->created_by === $user->id) {
                throw ValidationException::withMessages([
                    'customer' => 'You cannot reject a customer you registered.',
                ]);
            }

            $lockedCustomer->forceFill([
                'approval_status' => 'rejected',
                'rejected_by' => $user->id,
                'rejected_at' => now(),
                'rejection_reason' => $data['rejection_reason'],

                'approved_by' => null,
                'approved_at' => null,

                'status' => 'inactive',
            ])->save();
        });

        return back()->with(
            'success',
            'Customer registration rejected.'
        );
    }

    /**
     * Enforce organisational scope for individual actions.
     */
    private function ensureCustomerAccessible($user, Customer $customer): void
    {
        $allowed = $this->accessibleCustomers($user)
            ->whereKey($customer->id)
            ->exists();

        abort_unless($allowed, 403, 'You cannot access this customer.');
    }
}
