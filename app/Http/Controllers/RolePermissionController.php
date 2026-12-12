<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionController extends Controller
{
    private array $protectedRoles = ['super_admin', 'operations_manager'];

    /** Must match the keys in ReportController::catalog() */
    private const REPORTS = [
        'loan_register', 'portfolio_branch', 'portfolio_product', 'portfolio_officer', 'par', 'provisioning',
        'arrears', 'npl', 'writeoffs', 'maturing', 'top_borrowers',
        'dues', 'repayments', 'collections_daily',
        'income', 'income_summary', 'disbursements',
        'customer_register', 'new_customers', 'dormant', 'applications',
        'savings_register',
    ];

    private function authorizeAccess(): void
    {
        abort_unless(
            auth()->user()?->hasAnyRole(['super_admin', 'operations_manager']),
            403,
            'You are not allowed to manage roles and permissions.'
        );
    }

    private function editableRole(Role $role): void
    {
        abort_if(
            in_array($role->name, $this->protectedRoles, true),
            403,
            'This is a protected system role and cannot be modified.'
        );
    }

    /** Creates any missing report permission so it can be ticked on the role form. */
    private function ensureReportPermissions(): void
    {
        foreach (self::REPORTS as $report) {
            Permission::findOrCreate("reports.$report", 'web');
        }
    }

    private function permissionGroups()
    {
        $this->ensureReportPermissions();

        $groups = [
            'Dashboard' => [],
            'Company' => [],
            'Regions' => [],
            'Areas' => [],
            'Branches' => [],
            'Staff' => [],
            'Customers & KYC' => [],
            'Guarantors' => [],
            'Loan Products' => [],
            'Loan Applications & Approvals' => [],
            'Disbursements' => [],
            'Loans' => [],
            'Repayments' => [],
            'Savings' => [],
            'Accounting' => [],
            'Cash Management' => [],
            'Reports' => [],
            'Settings' => [],
            'Audit' => [],
            'Other' => [],
        ];

        $permissions = Permission::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        foreach ($permissions as $permission) {
            $name = strtolower($permission->name);

            $group = match (true) {
                // Must be first: names like reports.savings_register also match other groups
                Str::startsWith($name, 'reports.') => 'Reports',
                Str::contains($name, 'dashboard') => 'Dashboard',
                Str::contains($name, 'company') => 'Company',
                Str::contains($name, 'regions') => 'Regions',
                Str::contains($name, 'areas') => 'Areas',
                Str::contains($name, 'branches') => 'Branches',
                Str::contains($name, 'staff'),
                Str::contains($name, 'users'),
                Str::contains($name, 'roles'),
                Str::contains($name, 'permissions') => 'Staff',
                Str::contains($name, 'customers'),
                Str::contains($name, 'kyc') => 'Customers & KYC',
                Str::contains($name, 'guarantors') => 'Guarantors',
                Str::contains($name, 'loan products') => 'Loan Products',
                Str::contains($name, 'loan applications'),
                Str::contains($name, 'approvals') => 'Loan Applications & Approvals',
                Str::contains($name, 'disbursements') => 'Disbursements',
                Str::contains($name, 'loans') => 'Loans',
                Str::contains($name, 'repayments') => 'Repayments',
                Str::contains($name, 'savings') => 'Savings',
                Str::contains($name, 'accounting') => 'Accounting',
                Str::contains($name, 'cash') => 'Cash Management',
                Str::contains($name, 'reports') => 'Reports',
                Str::contains($name, 'settings') => 'Settings',
                Str::contains($name, 'audit') => 'Audit',
                default => 'Other',
            };

            $groups[$group][] = $permission;
        }

        return collect($groups)
            ->filter(fn ($items) => count($items) > 0)
            ->map(fn ($items) => collect($items));
    }

    public function index()
    {
        $this->authorizeAccess();

        $roles = Role::where('guard_name', 'web')
            ->withCount(['users', 'permissions'])
            ->orderBy('name')
            ->get();

        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $this->authorizeAccess();

        $groups = $this->permissionGroups();

        return view('roles.form', [
            'role' => null,
            'groups' => $groups,
            'selectedPermissions' => [],
            'pageTitle' => 'Create role',
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeAccess();

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-zA-Z0-9_-]+$/',
                Rule::unique('roles', 'name')->where('guard_name', 'web'),
                Rule::notIn($this->protectedRoles),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'integer',
                'distinct',
                Rule::exists('permissions', 'id')->where('guard_name', 'web'),
            ],
        ]);

        $role = Role::create([
            'name' => Str::lower($data['name']),
            'guard_name' => 'web',
        ]);

        $permissions = Permission::whereIn(
            'id',
            $data['permissions'] ?? []
        )->where('guard_name', 'web')->get();

        $role->syncPermissions($permissions);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        $this->authorizeAccess();
        $this->editableRole($role);

        abort_unless($role->guard_name === 'web', 404);

        return view('roles.form', [
            'role' => $role,
            'groups' => $this->permissionGroups(),
            'selectedPermissions' => $role->permissions->pluck('id')->map(fn ($id) => (int) $id)->all(),
            'pageTitle' => 'Edit role',
        ]);
    }

    public function update(Request $request, Role $role)
    {
        $this->authorizeAccess();
        $this->editableRole($role);

        abort_unless($role->guard_name === 'web', 404);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-zA-Z0-9_-]+$/',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web')
                    ->ignore($role->id),
                Rule::notIn($this->protectedRoles),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'integer',
                'distinct',
                Rule::exists('permissions', 'id')->where('guard_name', 'web'),
            ],
        ]);

        $role->update([
            'name' => Str::lower($data['name']),
        ]);

        $permissions = Permission::whereIn(
            'id',
            $data['permissions'] ?? []
        )->where('guard_name', 'web')->get();

        $role->syncPermissions($permissions);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role and permissions updated successfully.');
    }

    public function destroy(Role $role)
    {
        $this->authorizeAccess();
        $this->editableRole($role);

        abort_unless($role->guard_name === 'web', 404);

        if ($role->users()->exists()) {
            return back()->with(
                'error',
                'This role is assigned to users. Reassign those users before deleting it.'
            );
        }

        $role->delete();

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}