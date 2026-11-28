<?php

namespace App\Http\Controllers;

use App\Models\LoanProduct;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LoanProductController extends Controller
{
    private function authorizeProductAccess(Request $request, string $permission): void
    {
        $user = $request->user();

        abort_unless(
            $user->hasAnyRole(['super_admin', 'operations_manager'])
                && $user->can($permission),
            403,
            'You are not authorised to manage loan products.'
        );
    }

    public function index(Request $request)
    {
        $this->authorizeProductAccess($request, 'view loan products');

        $query = LoanProduct::query()->with('createdBy');

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $products = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => LoanProduct::count(),
            'active' => LoanProduct::where('is_active', true)->count(),
            'inactive' => LoanProduct::where('is_active', false)->count(),
        ];

        return view('loan-products.index', compact('products', 'stats'));
    }

    public function create(Request $request)
    {
        $this->authorizeProductAccess($request, 'create loan products');

        return view('loan-products.form', [
            'product' => new LoanProduct(),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeProductAccess($request, 'create loan products');

        $data = $this->validateProduct($request);

        $data['created_by'] = $request->user()->id;
        $data['is_active'] = $request->boolean('is_active');

        LoanProduct::create($data);

        return redirect()
            ->route('loan-products.index')
            ->with('success', 'Loan product created successfully.');
    }

    public function show(Request $request, LoanProduct $loanProduct)
    {
        $this->authorizeProductAccess($request, 'view loan products');

        $loanProduct->load('createdBy');

        return view('loan-products.show', compact('loanProduct'));
    }

    public function edit(Request $request, LoanProduct $loanProduct)
    {
        $this->authorizeProductAccess($request, 'edit loan products');

        return view('loan-products.form', [
            'product' => $loanProduct,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, LoanProduct $loanProduct)
    {
        $this->authorizeProductAccess($request, 'edit loan products');

        $data = $this->validateProduct($request, $loanProduct);

        $data['is_active'] = $request->boolean('is_active');

        $loanProduct->update($data);

        return redirect()
            ->route('loan-products.show', $loanProduct)
            ->with('success', 'Loan product updated successfully.');
    }

    public function toggle(Request $request, LoanProduct $loanProduct)
    {
        $this->authorizeProductAccess($request, 'edit loan products');

        $loanProduct->update([
            'is_active' => ! $loanProduct->is_active,
        ]);

        return back()->with(
            'success',
            $loanProduct->is_active
                ? 'Loan product activated successfully.'
                : 'Loan product deactivated successfully.'
        );
    }

    public function destroy(Request $request, LoanProduct $loanProduct)
    {
        $this->authorizeProductAccess($request, 'delete loan products');

        // Future loan applications will reference products.
        // Do not delete a product that has already been used.
        if (method_exists($loanProduct, 'applications')) {
            if ($loanProduct->applications()->exists()) {
                throw ValidationException::withMessages([
                    'product' => 'This product has loan applications. Deactivate it instead of deleting it.',
                ]);
            }
        }

        $loanProduct->delete();

        return redirect()
            ->route('loan-products.index')
            ->with('success', 'Loan product deleted successfully.');
    }

    private function validateProduct(
        Request $request,
        ?LoanProduct $product = null
    ): array {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('loan_products', 'code')->ignore($product?->id),
            ],
            'description' => ['nullable', 'string', 'max:5000'],

            'minimum_amount' => ['required', 'numeric', 'min:0'],
            'maximum_amount' => ['required', 'numeric', 'gt:minimum_amount'],

            'interest_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'interest_method' => [
                'required',
                Rule::in(['flat', 'reducing_balance']),
            ],
            'interest_rate_basis' => [
                'required',
                Rule::in(['annual', 'monthly', 'weekly', 'daily']),
            ],

            'minimum_term' => ['required', 'integer', 'min:1'],
            'maximum_term' => ['required', 'integer', 'gte:minimum_term'],
            'repayment_frequency' => [
                'required',
                Rule::in(['daily', 'weekly', 'biweekly', 'monthly']),
            ],

            'processing_fee_type' => [
                'required',
                Rule::in(['fixed', 'percentage']),
            ],
            'processing_fee_value' => ['required', 'numeric', 'min:0'],
            'minimum_processing_fee' => ['nullable', 'numeric', 'min:0'],
            'maximum_processing_fee' => ['nullable', 'numeric', 'min:0'],

            'requires_guarantor' => ['nullable', 'boolean'],
            'minimum_guarantors' => ['required', 'integer', 'min:0', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'maximum_amount.gt' => 'Maximum loan amount must be greater than minimum loan amount.',
            'maximum_term.gte' => 'Maximum repayment term cannot be less than minimum repayment term.',
        ]);
    }
}