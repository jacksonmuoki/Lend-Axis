<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\SavingsAccount;
use App\Services\SavingsService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SavingsController extends Controller
{
    private function authorizeSavings(): void
    {
        abort_unless(
            auth()->user()->can('view savings') ||
            auth()->user()->can('manage savings'),
            403
        );
    }

    public function index(Request $request)
    {
        $this->authorizeSavings();

        $user = auth()->user();

        $query = SavingsAccount::with([
            'customer',
            'branch',
        ]);

        // Enforce organisational data access.
        if (!$user->hasAnyRole(['super_admin', 'operations_manager'])) {
            if ($user->hasRole('regional_manager')) {
                abort_unless($user->region_id, 403);

                $query->whereHas('branch.area', function ($q) use ($user) {
                    $q->where('region_id', $user->region_id);
                });
            } elseif ($user->hasRole('area_manager')) {
                abort_unless($user->area_id, 403);

                $query->whereHas('branch', function ($q) use ($user) {
                    $q->where('area_id', $user->area_id);
                });
            } else {
                abort_unless($user->branch_id, 403);

                $query->where('branch_id', $user->branch_id);
            }
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('account_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery
                            ->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('national_id', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $accounts = $query->latest()->paginate(15)->withQueryString();

        return view('savings.index', compact('accounts'));
    }

    public function show(SavingsAccount $savings)
    {
        $this->authorizeSavings();

        $this->authorizeAccountAccess($savings);

        $savings->load([
            'customer',
            'branch',
            'transactions.receivedBy',
        ]);

        $transactions = $savings->transactions()
            ->where('status', 'posted')
            ->latest()
            ->paginate(20);

        return view('savings.show', compact('savings', 'transactions'));
    }

    public function createDeposit(SavingsAccount $savings)
    {
        abort_unless(auth()->user()->can('manage savings'), 403);

        $this->authorizeAccountAccess($savings);

        abort_unless($savings->status === 'active', 422);

        $savings->load('customer');

        return view('savings.deposit', compact('savings'));
    }

    public function storeDeposit(
        Request $request,
        SavingsAccount $savings,
        SavingsService $service
    ) {
        abort_unless(auth()->user()->can('manage savings'), 403);

        $this->authorizeAccountAccess($savings);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999'],
            'payment_method' => ['required', 'in:cash,mpesa,bank'],
            'reference' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $transaction = $service->deposit(
            $savings->id,
            (string) $validated['amount'],
            $validated['payment_method'],
            $validated['reference'] ?? null,
            auth()->id(),
            $validated['notes'] ?? null
        );

        return redirect()
            ->route('savings.show', $savings)
            ->with('success', 'Deposit recorded successfully. Transaction: ' . $transaction->transaction_number);
    }

    private function authorizeAccountAccess(SavingsAccount $account): void
    {
        $user = auth()->user();

        if ($user->hasAnyRole(['super_admin', 'operations_manager'])) {
            return;
        }

        if ($user->hasRole('regional_manager')) {
            abort_unless(
                $user->region_id &&
                $account->branch()->whereHas('area', function ($q) use ($user) {
                    $q->where('region_id', $user->region_id);
                })->exists(),
                403
            );

            return;
        }

        if ($user->hasRole('area_manager')) {
            abort_unless(
                $user->area_id &&
                $account->branch()->where('area_id', $user->area_id)->exists(),
                403
            );

            return;
        }

        abort_unless(
            $user->branch_id &&
            $account->branch_id === $user->branch_id,
            403
        );
    }
}
 