<?php

namespace App\Http\Controllers;

use App\Models\DarajaTransaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class DarajaTransactionController extends Controller
{
    /**
     * Restrict Daraja transaction access.
     */
    private function authorizeAccess(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->hasAnyRole([
                'super_admin',
                'operations_manager',
            ]),
            403,
            'You are not authorized to access Daraja transactions.'
        );
    }

    /**
     * Display Daraja transactions.
     */
    public function index(Request $request)
    {
        $this->authorizeAccess();

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'status' => [
                'nullable',
                'in:all,successful,suspense,review,failed,pending'
            ],
            'transaction_type' => [
                'nullable',
                'in:all,c2b,b2c'
            ],
            'direction' => [
                'nullable',
                'in:all,incoming,outgoing'
            ],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $base = DarajaTransaction::query();

        $stats = [
            'total' => (clone $base)->count(),

            'successful' => (clone $base)
                ->where('status', 'successful')
                ->count(),

            'suspense' => (clone $base)
                ->where('status', 'suspense')
                ->count(),

            'review' => (clone $base)
                ->where('status', 'review')
                ->count(),

            'failed' => (clone $base)
                ->where('status', 'failed')
                ->count(),

            'incoming' => (clone $base)
                ->where('direction', 'incoming')
                ->where('status', 'successful')
                ->sum('amount'),

            'outgoing' => (clone $base)
                ->where('direction', 'outgoing')
                ->where('status', 'successful')
                ->sum('amount'),

            'allocated' => (clone $base)
                ->where('transaction_type', 'c2b')
                ->sum('allocated_amount'),

            'suspense_amount' => (clone $base)
                ->where('transaction_type', 'c2b')
                ->sum('suspense_amount'),
        ];

        $transactions = DarajaTransaction::query()
            ->with([
                'customer',
                'loan',
                'loanApplication',
                'loanRepayment',
                'initiatedBy',
            ])
            ->when(
                $filters['search'] ?? null,
                function (Builder $query, string $search) {
                    $query->where(function (Builder $sub) use ($search) {
                        $sub->where('local_reference', 'like', "%{$search}%")
                            ->orWhere('provider_receipt', 'like', "%{$search}%")
                            ->orWhere('conversation_id', 'like', "%{$search}%")
                            ->orWhere('originator_conversation_id', 'like', "%{$search}%")
                            ->orWhere('account_reference', 'like', "%{$search}%")
                            ->orWhere('phone_number', 'like', "%{$search}%")
                            ->orWhere('result_description', 'like', "%{$search}%")
                            ->orWhereHas('customer', function (Builder $customer) use ($search) {
                                $customer->where('customer_number', 'like', "%{$search}%")
                                    ->orWhere('first_name', 'like', "%{$search}%")
                                    ->orWhere('middle_name', 'like', "%{$search}%")
                                    ->orWhere('last_name', 'like', "%{$search}%")
                                    ->orWhere('phone', 'like', "%{$search}%");
                            })
                            ->orWhereHas('loan', function (Builder $loan) use ($search) {
                                $loan->where('loan_number', 'like', "%{$search}%");
                            });
                    });
                }
            )
            ->when(
                ($filters['status'] ?? 'all') !== 'all',
                function (Builder $query) use ($filters) {
                    $query->where('status', $filters['status']);
                }
            )
            ->when(
                ($filters['transaction_type'] ?? 'all') !== 'all',
                function (Builder $query) use ($filters) {
                    $query->where(
                        'transaction_type',
                        $filters['transaction_type']
                    );
                }
            )
            ->when(
                ($filters['direction'] ?? 'all') !== 'all',
                function (Builder $query) use ($filters) {
                    $query->where('direction', $filters['direction']);
                }
            )
            ->when($filters['from'] ?? null, function (Builder $query, $date) {
                $query->whereDate('transacted_at', '>=', $date);
            })
            ->when($filters['to'] ?? null, function (Builder $query, $date) {
                $query->whereDate('transacted_at', '<=', $date);
            })
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('daraja-transactions.index', compact(
            'transactions',
            'stats',
            'filters'
        ));
    }

    /**
     * Display one Daraja transaction.
     */
    public function show(DarajaTransaction $transaction)
    {
        $this->authorizeAccess();

        $transaction->load([
            'customer',
            'loanApplication',
            'loan',
            'loanRepayment',
            'initiatedBy',
            'reconciliationLogs.performedBy',
            'reconciliationLogs.matchedCustomer',
            'reconciliationLogs.matchedLoan',
        ]);

        return view('daraja-transactions.show', [
            'transaction' => $transaction,
        ]);
    }

    /**
     * Display transactions requiring reconciliation or investigation.
     */
    public function reconciliation()
    {
        $this->authorizeAccess();

        $base = DarajaTransaction::query();

        $stats = [
            'suspense_count' => (clone $base)
                ->where('status', 'suspense')
                ->count(),

            'suspense_amount' => (clone $base)
                ->where('transaction_type', 'c2b')
                ->sum('suspense_amount'),

            'review_count' => (clone $base)
                ->where('status', 'review')
                ->count(),

            'failed_count' => (clone $base)
                ->where('status', 'failed')
                ->count(),

            'unfinalised_count' => (clone $base)
                ->where('transaction_type', 'b2c')
                ->where('status', 'successful')
                ->whereNull('loan_finalized_at')
                ->count(),
        ];

        $transactions = DarajaTransaction::query()
            ->with([
                'customer',
                'loanApplication',
                'loan',
                'loanRepayment',
                'initiatedBy',
            ])
            ->where(function (Builder $query) {
                $query->whereIn('status', [
                    'suspense',
                    'review',
                    'failed',
                ])->orWhere(function (Builder $b2c) {
                    $b2c->where('transaction_type', 'b2c')
                        ->where('status', 'successful')
                        ->whereNull('loan_finalized_at');
                });
            })
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('daraja-transactions.reconciliation', compact(
            'transactions',
            'stats'
        ));
    }
}
