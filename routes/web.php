
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrganisationController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\GuarantorController;
use App\Http\Controllers\GuarantorApprovalController;
use App\Http\Controllers\CustomerApprovalController;
use App\Http\Controllers\LoanProductController;
use App\Http\Controllers\LoanBookingController;
use App\Http\Controllers\LoanApprovalController;
use App\Http\Controllers\SavingsController;
use App\Http\Controllers\LoanApplicationSubmissionController;
use App\Http\Controllers\LoanDisbursementController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CustomReportController;
use App\Http\Controllers\MpesaTransactionController;
use App\Http\Controllers\DarajaTransactionController;
use App\Http\Middleware\EnsureReportAccess;
use App\Http\Controllers\ManualLoanRepaymentController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\SystemSettingsController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Guest Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:10,1');

});

/*
|--------------------------------------------------------------------------
| Authenticated Application Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | M-Pesa Transactions
    |--------------------------------------------------------------------------
    */

    Route::get('/mpesa-transactions', [MpesaTransactionController::class, 'index'])
        ->name('mpesa-transactions.index');

    Route::get('/mpesa-transactions/{mpesaTransaction}', [MpesaTransactionController::class, 'show'])
        ->name('mpesa-transactions.show');

    /*
    |--------------------------------------------------------------------------
    | Daraja Transactions and Reconciliation
    |--------------------------------------------------------------------------
    */

    Route::prefix('daraja')
        ->name('daraja.')
        ->controller(DarajaTransactionController::class)
        ->group(function () {

            Route::get('/transactions', 'index')
                ->name('transactions.index');

            Route::get('/transactions/{transaction}', 'show')
                ->whereNumber('transaction')
                ->name('transactions.show');

            Route::get('/reconciliation', 'reconciliation')
                ->name('reconciliation');

        });

    /*
    |--------------------------------------------------------------------------
    | Manual Loan Repayments
    |--------------------------------------------------------------------------
    */

    Route::prefix('manual-repayments')
        ->name('manual-repayments.')
        ->controller(ManualLoanRepaymentController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/create', 'create')->name('create');

            Route::get('/search-customers', 'searchCustomers')
                ->name('search-customers');

            Route::post('/', 'store')->name('store');

            Route::get('/{repayment}', 'show')
                ->whereNumber('repayment')
                ->name('show');

        });

    /*
    |--------------------------------------------------------------------------
    | System Settings and Company Profile Settings
    |--------------------------------------------------------------------------
    */

    Route::prefix('settings')
        ->name('settings.')
        ->group(function () {

            Route::get('/', [SystemSettingsController::class, 'index'])
                ->middleware('permission:view settings')
                ->name('index');

            // Company profile settings
            Route::put('/company-profile', [CompanyProfileController::class, 'update'])
                ->middleware('permission:manage settings')
                ->name('company-profile.update');

            // Individual system settings groups
            Route::put('/{group}', [SystemSettingsController::class, 'update'])
                ->middleware('permission:manage settings')
                ->name('update');

        });

    /*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */

    Route::prefix('reports')
        ->name('reports.')
        ->middleware(EnsureReportAccess::class)
        ->group(function () {

            Route::get('/', [ReportController::class, 'browser'])
                ->name('index');

            Route::get('/browser', [ReportController::class, 'browser'])
                ->name('browser');

            Route::get('/diagnostics', [ReportController::class, 'diagnostics'])
                ->name('diagnostics');

            Route::get('/custom', [CustomReportController::class, 'index'])
                ->name('custom');

            Route::get('/custom/export', [CustomReportController::class, 'export'])
                ->name('custom.export');

            Route::post('/custom/save', [CustomReportController::class, 'save'])
                ->name('custom.save');

            Route::delete('/custom/{id}', [CustomReportController::class, 'destroy'])
                ->whereNumber('id')
                ->name('custom.destroy');

            Route::get('/{report}', [ReportController::class, 'show'])
                ->name('show');

        });

    /*
    |--------------------------------------------------------------------------
    | Bulk Disbursements and Payout Retry
    |--------------------------------------------------------------------------
    */

    Route::post('/disbursements/bulk', [LoanDisbursementController::class, 'bulkMpesa'])
        ->name('disbursements.bulk');

    Route::post('/disbursements/payouts/{transaction}/retry', [LoanDisbursementController::class, 'retryMpesa'])
        ->name('disbursements.retry');

    /*
    |--------------------------------------------------------------------------
    | Loan Applications - Submission
    |--------------------------------------------------------------------------
    */

    Route::prefix('loan-applications')
        ->name('loan-applications.')
        ->controller(LoanApplicationSubmissionController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/{application}', 'show')
                ->whereNumber('application')
                ->name('show');

            Route::patch('/{application}/submit', 'submit')
                ->whereNumber('application')
                ->name('submit');

        });

    /*
    |--------------------------------------------------------------------------
    | Loan Disbursements
    |--------------------------------------------------------------------------
    */

    Route::prefix('disbursements')
        ->name('disbursements.')
        ->controller(LoanDisbursementController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/applications/{application}', 'show')
                ->whereNumber('application')
                ->name('show');

            Route::post('/applications/{application}', 'store')
                ->name('store');

            Route::post('/applications/{application}/daraja', 'initiateMpesa')
                ->name('daraja');

        });

    /*
    |--------------------------------------------------------------------------
    | Loans
    |--------------------------------------------------------------------------
    */

    Route::prefix('loans')
        ->name('loans.')
        ->controller(LoanController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/{loan}', 'show')->name('show');

        });

    /*
    |--------------------------------------------------------------------------
    | Users and Staff
    |--------------------------------------------------------------------------
    */

    Route::prefix('users')
        ->name('users.')
        ->controller(StaffController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/create', 'create')->name('create');

            Route::post('/', 'store')->name('store');

            Route::get('/{user}', 'show')->name('show');

            Route::get('/{user}/edit', 'edit')->name('edit');

            Route::put('/{user}', 'update')->name('update');

            Route::patch('/{user}/status', 'toggle')->name('toggle');

        });

    /*
    |--------------------------------------------------------------------------
    | Organisation: Regions, Areas and Branches
    |--------------------------------------------------------------------------
    */

    foreach (['regions', 'areas', 'branches'] as $type) {

        Route::get("/{$type}", [OrganisationController::class, 'index'])
            ->defaults('type', $type)
            ->name("{$type}.index");

        Route::get("/{$type}/create", [OrganisationController::class, 'create'])
            ->defaults('type', $type)
            ->name("{$type}.create");

        Route::post("/{$type}", [OrganisationController::class, 'store'])
            ->defaults('type', $type)
            ->name("{$type}.store");

        Route::get("/{$type}/{record}", [OrganisationController::class, 'show'])
            ->whereNumber('record')
            ->defaults('type', $type)
            ->name("{$type}.show");

        Route::get("/{$type}/{record}/edit", [OrganisationController::class, 'edit'])
            ->whereNumber('record')
            ->defaults('type', $type)
            ->name("{$type}.edit");

        Route::put("/{$type}/{record}", [OrganisationController::class, 'update'])
            ->whereNumber('record')
            ->defaults('type', $type)
            ->name("{$type}.update");

        Route::patch("/{$type}/{record}/status", [OrganisationController::class, 'toggle'])
            ->whereNumber('record')
            ->defaults('type', $type)
            ->name("{$type}.toggle");

        Route::delete("/{$type}/{record}", [OrganisationController::class, 'destroy'])
            ->whereNumber('record')
            ->defaults('type', $type)
            ->name("{$type}.destroy");

    }

    /*
    |--------------------------------------------------------------------------
    | Customers
    |--------------------------------------------------------------------------
    */

    Route::prefix('customers')
        ->name('customers.')
        ->controller(CustomerController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/create', 'create')->name('create');

            Route::post('/', 'store')->name('store');

            Route::get('/{customer}', 'show')->name('show');

            Route::get('/{customer}/edit', 'edit')->name('edit');

            Route::put('/{customer}', 'update')->name('update');

            Route::patch('/{customer}/status', 'toggle')->name('toggle');

        });

    /*
    |--------------------------------------------------------------------------
    | Customer Approvals
    |--------------------------------------------------------------------------
    */

    Route::prefix('customer-approvals')
        ->name('customer-approvals.')
        ->controller(CustomerApprovalController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::patch('/{customer}/approve', 'approve')->name('approve');

            Route::patch('/{customer}/reject', 'reject')->name('reject');

        });

    /*
    |--------------------------------------------------------------------------
    | Guarantors
    |--------------------------------------------------------------------------
    */

    Route::prefix('guarantors')
        ->name('guarantors.')
        ->controller(GuarantorController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/create', 'create')->name('create');

            Route::post('/', 'store')->name('store');

            Route::get('/{guarantor}', 'show')->name('show');

            Route::get('/{guarantor}/edit', 'edit')->name('edit');

            Route::put('/{guarantor}', 'update')->name('update');

            Route::patch('/{guarantor}/status', 'updateStatus')->name('status');

            Route::delete('/{guarantor}', 'destroy')->name('destroy');

        });

    /*
    |--------------------------------------------------------------------------
    | Guarantor Approvals
    |--------------------------------------------------------------------------
    */

    Route::prefix('guarantor-approvals')
        ->name('guarantor-approvals.')
        ->controller(GuarantorApprovalController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::patch('/{guarantor}/approve', 'approve')->name('approve');

            Route::patch('/{guarantor}/reject', 'reject')->name('reject');

        });

    /*
    |--------------------------------------------------------------------------
    | Savings
    |--------------------------------------------------------------------------
    */

    Route::prefix('savings')
        ->name('savings.')
        ->controller(SavingsController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/{savings}', 'show')->name('show');

            Route::get('/{savings}/deposit', 'createDeposit')->name('deposit.create');

            Route::post('/{savings}/deposit', 'storeDeposit')->name('deposit.store');

        });

    /*
    |--------------------------------------------------------------------------
    | Loan Products
    |--------------------------------------------------------------------------
    */

    Route::prefix('loan-products')
        ->name('loan-products.')
        ->controller(LoanProductController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/create', 'create')->name('create');

            Route::post('/', 'store')->name('store');

            Route::get('/{loanProduct}', 'show')->name('show');

            Route::get('/{loanProduct}/edit', 'edit')->name('edit');

            Route::put('/{loanProduct}', 'update')->name('update');

            Route::patch('/{loanProduct}/status', 'toggle')->name('toggle');

            Route::delete('/{loanProduct}', 'destroy')->name('destroy');

        });

    /*
    |--------------------------------------------------------------------------
    | Loan Applications - Booking
    |--------------------------------------------------------------------------
    */

    Route::prefix('loan-applications')
        ->name('loan-applications.')
        ->controller(LoanBookingController::class)
        ->group(function () {

            Route::get('/create', 'create')->name('create');

            Route::get('/customer-lookup', 'lookupCustomer')->name('customer-lookup');

            Route::post('/', 'store')->name('store');

        });

    /*
    |--------------------------------------------------------------------------
    | Loan Approvals
    |--------------------------------------------------------------------------
    */

    Route::prefix('approvals')
        ->name('approvals.')
        ->controller(LoanApprovalController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/{application}', 'show')
                ->whereNumber('application')
                ->name('show');

            Route::patch('/{application}/approve', 'approve')
                ->whereNumber('application')
                ->name('approve');

            Route::patch('/{application}/reject', 'reject')
                ->whereNumber('application')
                ->name('reject');

            Route::patch('/{application}/return', 'returnApplication')
                ->whereNumber('application')
                ->name('return');

        });

    /*
    |--------------------------------------------------------------------------
    | Roles and Permissions
    |--------------------------------------------------------------------------
    */

    Route::prefix('roles')
        ->name('roles.')
        ->controller(RolePermissionController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/create', 'create')->name('create');

            Route::post('/', 'store')->name('store');

            Route::get('/{role}/edit', 'edit')->name('edit');

            Route::put('/{role}', 'update')->name('update');

            Route::delete('/{role}', 'destroy')->name('destroy');

        });

    /*
    |--------------------------------------------------------------------------
    | Standalone Company Profile Page
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:super_admin')
        ->prefix('company-profile')
        ->name('company-profile.')
        ->group(function () {

            Route::get('/', [CompanyProfileController::class, 'edit'])
                ->name('edit');

            Route::put('/', [CompanyProfileController::class, 'update'])
                ->name('update');

        });

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

});
