<?php

// Save as config/report_access.php
// Replace the role names with yours. '*' means every report, plus saved reports and diagnostics.
// A role not listed here gets no reports.

return [
    'super_admin' => ['*'],

    'manager' => [
        'loan_register', 'portfolio_branch', 'portfolio_product', 'portfolio_officer', 'par', 'provisioning',
        'arrears', 'npl', 'writeoffs', 'maturing', 'top_borrowers',
        'dues', 'repayments', 'collections_daily', 'income', 'income_summary', 'disbursements',
        'customer_register', 'new_customers', 'dormant', 'applications', 'savings_register',
    ],

    'loan_officer' => [
        'loan_register', 'arrears', 'maturing', 'dues',
        'customer_register', 'new_customers', 'dormant', 'applications',
    ],

    'cashier' => ['dues', 'repayments', 'collections_daily', 'savings_register'],
];