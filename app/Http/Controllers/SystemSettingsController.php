<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Services\SystemSettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SystemSettingsController extends Controller
{
    public function __construct(
        protected SystemSettingsService $settings
    ) {}

    /**
     * Display all system settings.
     */
    public function index()
    {
        abort_unless(auth()->user()->can('view settings'), 403);

        $companyProfile = CompanyProfile::first();

        return view('settings.index', [
            'settings' => $this->settings->all(),
            'canManageSettings' => auth()->user()->can('manage settings'),
            'companyProfile' => $companyProfile,
        ]);
    }

    /**
     * Update a settings group.
     */
    public function update(Request $request, string $group)
    {
        abort_unless(auth()->user()->can('manage settings'), 403);

        $allowedGroups = [
            'general',
            'loans',
            'repayments',
            'organisation',
            'mpesa',
            'notifications',
            'security',
        ];

        abort_unless(in_array($group, $allowedGroups, true), 404);

        $definitions = $this->definitions()[$group] ?? [];

        $rules = [];

        foreach ($definitions as $key => $definition) {
            $rules[$key] = $definition['rules'];
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($group, $validated, $definitions) {
            foreach ($validated as $key => $value) {
                $definition = $definitions[$key];

                // Preserve existing sensitive values when inputs are blank.
                if (
                    ($definition['sensitive'] ?? false)
                    && ($value === null || $value === '')
                ) {
                    continue;
                }

                $this->settings->set(
                    $group,
                    $key,
                    $value,
                    $definition['type'] ?? 'string',
                    $definition['description'] ?? null,
                    $definition['sensitive'] ?? false
                );
            }
        });

        return redirect()
            ->route('settings.index')
            ->with(
                'success',
                ucfirst($group) . ' settings updated successfully.'
            );
    }

    /**
     * Allowed settings and validation rules.
     */
    private function definitions(): array
    {
        return [
            'general' => [
                'system_name' => [
                    'rules' => ['nullable', 'string', 'max:100'],
                    'description' => 'Name displayed across the application.',
                ],
                'timezone' => [
                    'rules' => ['required', 'timezone'],
                    'description' => 'System timezone.',
                ],
                'date_format' => [
                    'rules' => ['required', 'in:d/m/Y,Y-m-d,d M Y'],
                    'description' => 'Preferred date display format.',
                ],
                'currency' => [
                    'rules' => ['required', 'in:KES'],
                    'description' => 'System currency.',
                ],
                'financial_year_start' => [
                    'rules' => ['required', 'date_format:m-d'],
                    'description' => 'Financial year start month and day.',
                ],
            ],

            'loans' => [
                'default_interest_method' => [
                    'rules' => ['required', 'in:flat,reducing_balance'],
                    'description' => 'Default loan interest calculation method.',
                ],
                'default_interest_rate' => [
                    'rules' => ['required', 'numeric', 'min:0', 'max:100'],
                    'type' => 'float',
                    'description' => 'Default interest rate.',
                ],
                'minimum_loan_amount' => [
                    'rules' => ['required', 'numeric', 'min:0'],
                    'type' => 'float',
                    'description' => 'Minimum permitted loan amount.',
                ],
                'maximum_loan_amount' => [
                    'rules' => ['required', 'numeric', 'gt:minimum_loan_amount'],
                    'type' => 'float',
                    'description' => 'Maximum permitted loan amount.',
                ],
                'default_repayment_frequency' => [
                    'rules' => ['required', 'in:daily,weekly,biweekly,monthly'],
                    'description' => 'Default repayment frequency.',
                ],
            ],

            'repayments' => [
                'allocation_order' => [
                    'rules' => ['required', 'in:oldest_loan_first'],
                    'description' => 'Order in which repayments are allocated.',
                ],
                'allocation_priority' => [
                    'rules' => ['required', 'in:interest_first,principal_first'],
                    'description' => 'Order of interest and principal allocation.',
                ],
                'allow_excess_to_savings' => [
                    'rules' => ['required', 'boolean'],
                    'type' => 'boolean',
                    'description' => 'Transfer excess repayments into savings.',
                ],
            ],

            'organisation' => [
                'head_office_name' => [
                    'rules' => ['nullable', 'string', 'max:150'],
                    'description' => 'Head Office display name.',
                ],
                'allow_branch_setting_overrides' => [
                    'rules' => ['required', 'boolean'],
                    'type' => 'boolean',
                    'description' => 'Allow branch-level overrides where supported.',
                ],
            ],

            'mpesa' => [
                'environment' => [
                    'rules' => ['required', 'in:sandbox,production'],
                    'description' => 'Safaricom Daraja environment.',
                ],
                'shortcode' => [
                    'rules' => ['nullable', 'string', 'max:30'],
                    'description' => 'M-Pesa PayBill or shortcode.',
                ],
                'consumer_key' => [
                    'rules' => ['nullable', 'string', 'max:500'],
                    'sensitive' => true,
                    'description' => 'Daraja consumer key.',
                ],
                'consumer_secret' => [
                    'rules' => ['nullable', 'string', 'max:500'],
                    'sensitive' => true,
                    'description' => 'Daraja consumer secret.',
                ],
                'passkey' => [
                    'rules' => ['nullable', 'string', 'max:1000'],
                    'sensitive' => true,
                    'description' => 'Daraja Lipa Na M-Pesa passkey.',
                ],
            ],

            'notifications' => [
                'sms_enabled' => [
                    'rules' => ['required', 'boolean'],
                    'type' => 'boolean',
                    'description' => 'Enable SMS notifications.',
                ],
                'email_enabled' => [
                    'rules' => ['required', 'boolean'],
                    'type' => 'boolean',
                    'description' => 'Enable email notifications.',
                ],
                'repayment_reminders' => [
                    'rules' => ['required', 'boolean'],
                    'type' => 'boolean',
                    'description' => 'Enable repayment reminders.',
                ],
                'overdue_alerts' => [
                    'rules' => ['required', 'boolean'],
                    'type' => 'boolean',
                    'description' => 'Enable overdue alerts.',
                ],
            ],

            'security' => [
                'session_lifetime' => [
                    'rules' => ['required', 'integer', 'min:5', 'max:1440'],
                    'type' => 'integer',
                    'description' => 'Session lifetime in minutes.',
                ],
                'password_min_length' => [
                    'rules' => ['required', 'integer', 'min:8', 'max:64'],
                    'type' => 'integer',
                    'description' => 'Minimum password length.',
                ],
            ],
        ];
    }
}
