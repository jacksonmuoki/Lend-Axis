<?php

namespace App\Http\Controllers;

use App\Models\MpesaTransaction;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class MpesaTransactionController extends Controller
{
    private function authorizeAccess(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->hasAnyRole([
                'super_admin',
                'operations_manager',
            ]),
            403,
            'You are not authorized to access M-Pesa transactions.'
        );
    }

    public function index(Request $request)
    {
        $this->authorizeAccess();

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', 'in:all,successful,suspense,pending,posted,failed,reversed'],
            'direction' => ['nullable', 'in:all,collection,disbursement'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $base = MpesaTransaction::query();

        $stats = [
            'total' => (clone $base)->count(),

            'successful' => (clone $base)
                ->where('status', 'successful')
                ->count(),

            'suspense' => (clone $base)
                ->where('posting_status', 'unmatched')
                ->count(),

            'pending' => (clone $base)
                ->whereIn('status', ['received', 'pending'])
                ->count(),

            'posted' => (clone $base)
                ->where('posting_status', 'posted')
                ->count(),

            'failed' => (clone $base)
                ->where('status', 'failed')
                ->count(),

            'reversed' => (clone $base)
                ->where('posting_status', 'reversed')
                ->count(),

            'collections' => (clone $base)
                ->where('direction', 'collection')
                ->where('status', 'successful')
                ->sum('amount'),
        ];

        $transactions = MpesaTransaction::query()
            ->with([
                'customer',
                'loan',
                'loanApplication',
                'savingsAccount',
            ])
            ->when($filters['search'] ?? null, function (Builder $query, $search) {
                $query->where(function (Builder $sub) use ($search) {
                    $sub->where('mpesa_receipt_number', 'like', "%{$search}%")
                        ->orWhere('provider_reference', 'like', "%{$search}%")
                        ->orWhere('external_reference', 'like', "%{$search}%")
                        ->orWhere('merchant_reference', 'like', "%{$search}%")
                        ->orWhere('account_reference', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%")
                        ->orWhere('conversation_id', 'like', "%{$search}%")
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
            })
            ->when(($filters['status'] ?? 'all') !== 'all', function (Builder $query) use ($filters) {
                switch ($filters['status']) {
                    case 'suspense':
                        $query->where('posting_status', 'unmatched');
                        break;

                    case 'posted':
                        $query->where('posting_status', 'posted');
                        break;

                    case 'reversed':
                        $query->where('posting_status', 'reversed');
                        break;

                    case 'pending':
                        $query->whereIn('status', ['received', 'pending']);
                        break;

                    case 'successful':
                        $query->where('status', 'successful');
                        break;

                    case 'failed':
                        $query->where('status', 'failed');
                        break;
                }
            })
            ->when(($filters['direction'] ?? 'all') !== 'all', function (Builder $query) use ($filters) {
                $query->where('direction', $filters['direction']);
            })
            ->when($filters['from'] ?? null, function (Builder $query, $date) {
                $query->whereDate('created_at', '>=', $date);
            })
            ->when($filters['to'] ?? null, function (Builder $query, $date) {
                $query->whereDate('created_at', '<=', $date);
            })
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('mpesa-transactions.index', compact(
            'transactions',
            'stats',
            'filters'
        ));
    }

    public function show(MpesaTransaction $mpesaTransaction)
    {
        $this->authorizeAccess();

        $mpesaTransaction->load([
            'customer',
            'loan',
            'loanApplication',
            'savingsAccount',
            'loanRepayment',
            'savingsTransaction',
        ]);

        return view('mpesa-transactions.show', [
            'transaction' => $mpesaTransaction,
        ]);
    }
}
