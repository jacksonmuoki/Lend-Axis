<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Services\ManualLoanRepaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ManualLoanRepaymentController extends Controller
{
    public function __construct(
        protected ManualLoanRepaymentService $repaymentService
    ) {
    }

    /**
     * Display manual repayment history.
     */
    public function index(Request $request): View
    {
        $this->authorizeManualRepayments();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'payment_method' => [
                'nullable',
                'in:cash,mpesa,bank',
            ],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $query = LoanRepayment::query()
            ->with([
                'loan',
                'customer',
                'receivedBy',
            ])
            ->whereNull('daraja_transaction_id')
            ->where('status', 'posted')
            ->latest('paid_at');

        if (!empty($validated['search'])) {
            $search = trim($validated['search']);

            $query->where(function ($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                    ->orWhere('reference', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery
                            ->where('customer_number', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('middle_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('national_id', 'like', "%{$search}%");
                    })
                    ->orWhereHas('loan', function ($loanQuery) use ($search) {
                        $loanQuery->where(
                            'loan_number',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        if (!empty($validated['payment_method'])) {
            $query->where(
                'payment_method',
                $validated['payment_method']
            );
        }

        if (!empty($validated['from'])) {
            $query->whereDate('paid_at', '>=', $validated['from']);
        }

        if (!empty($validated['to'])) {
            $query->whereDate('paid_at', '<=', $validated['to']);
        }

        $repayments = $query
            ->paginate(25)
            ->withQueryString();

        $statsQuery = LoanRepayment::query()
            ->whereNull('daraja_transaction_id')
            ->where('status', 'posted');

        $stats = [
            'total_count' => (clone $statsQuery)->count(),
            'total_amount' => (clone $statsQuery)->sum('amount'),
            'today_count' => (clone $statsQuery)
                ->whereDate('paid_at', today())
                ->count(),
            'today_amount' => (clone $statsQuery)
                ->whereDate('paid_at', today())
                ->sum('amount'),
        ];

        return view('manual-repayments.index', compact(
            'repayments',
            'stats',
            'validated'
        ));
    }

    /**
     * Display the manual repayment form.
     */
    public function create(): View
    {
        $this->authorizeManualRepayments();

        return view('manual-repayments.create');
    }

    /**
     * Search customers and return their active loans.
     */
    public function searchCustomers(Request $request): JsonResponse
    {
        $this->authorizeManualRepayments();

        $validated = $request->validate([
            'search' => ['required', 'string', 'min:2', 'max:100'],
        ]);

        $search = trim($validated['search']);

        $customers = Customer::query()
            ->where(function ($query) use ($search) {
                $query->where('customer_number', 'like', "%{$search}%")
                    ->orWhere('national_id', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('alternative_phone', 'like', "%{$search}%");
            })
            ->limit(15)
            ->get();

        $results = $customers->map(function (Customer $customer) {
            $loans = Loan::query()
                ->where('customer_id', $customer->id)
                ->where('status', 'active')
                ->where('outstanding_balance', '>', 0)
                ->orderBy('disbursed_at')
                ->orderBy('id')
                ->get([
                    'id',
                    'loan_number',
                    'outstanding_principal',
                    'outstanding_interest',
                    'outstanding_balance',
                    'status',
                ]);

            return [
                'id' => $customer->id,
                'customer_number' => $customer->customer_number,
                'name' => trim(implode(' ', array_filter([
                    $customer->first_name,
                    $customer->middle_name,
                    $customer->last_name,
                ]))),
                'phone' => $customer->phone,
                'national_id' => $customer->national_id,
                'loans' => $loans,
            ];
        });

        return response()->json([
            'customers' => $results,
        ]);
    }

    /**
     * Post a manual repayment immediately.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeManualRepayments();

        $validated = $request->validate([
            'loan_id' => [
                'required',
                'integer',
                'exists:loans,id',
            ],
            'amount' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
            ],
            'payment_method' => [
                'required',
                'in:cash,mpesa,bank',
            ],
            'paid_at' => [
                'required',
                'date',
                'before_or_equal:now',
            ],
            'reference' => [
                'nullable',
                'string',
                'max:150',
            ],
            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $loan = Loan::findOrFail($validated['loan_id']);

        $repayment = $this->repaymentService->post(
            $loan,
            $request->user(),
            $validated
        );

        return redirect()
            ->route('manual-repayments.show', $repayment)
            ->with(
                'success',
                'Payment posted successfully. Receipt '
                    . $repayment->receipt_number
                    . ' has been generated.'
            );
    }

    /**
     * Display a posted repayment and its allocations.
     */
    public function show(LoanRepayment $repayment): View
    {
        $this->authorizeManualRepayments();

        if ($repayment->daraja_transaction_id !== null) {
            abort(404);
        }

        $repayment->load([
            'loan',
            'customer',
            'receivedBy',
            'allocations.schedule',
        ]);

        return view('manual-repayments.show', compact('repayment'));
    }

    /**
     * Restrict manual repayment access to accounting managers.
     */
    private function authorizeManualRepayments(): void
    {
        abort_unless(
            auth()->check()
            && auth()->user()->can('manage accounting'),
            403,
            'You are not authorized to manage manual repayments.'
        );
    }
}
