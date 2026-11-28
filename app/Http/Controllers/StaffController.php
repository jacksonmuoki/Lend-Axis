<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Region;
use App\Models\Area;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class StaffController extends Controller
{
    private function isGlobal(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'operations_manager']);
    }

    private function authorizePermission(string $permission): void
    {
        abort_unless(auth()->user()->can($permission), 403);
    }

    private function staffQuery()
    {
        $user = auth()->user();

        $query = User::with([
            'roles',
            'region',
            'area',
            'branch',
        ]);

        if ($this->isGlobal($user)) {
            return $query;
        }

        if ($user->hasRole('regional_manager')) {
            return $query->where('region_id', $user->region_id);
        }

        if ($user->hasRole('area_manager')) {
            return $query->where('area_id', $user->area_id);
        }

        if ($user->hasRole('branch_manager')) {
            return $query->where('branch_id', $user->branch_id);
        }

        return $query->where('branch_id', $user->branch_id)
            ->whereNotNull('branch_id');
    }

    private function allowedRoles(): array
    {
        $user = auth()->user();

        if ($user->hasRole('super_admin')) {
            $allowed = Role::where('guard_name', 'web')->pluck('name')->all();
        } elseif ($user->hasRole('operations_manager')) {
            $allowed = Role::where('guard_name', 'web')
                ->where('name', '!=', 'super_admin')
                ->pluck('name')
                ->all();
        } elseif ($user->hasRole('regional_manager')) {
            $allowed = [
                'area_manager',
                'branch_manager',
                'loan_officer',
                'credit_officer',
                'cashier',
                'accountant',
                'auditor',
            ];
        } elseif ($user->hasRole('area_manager')) {
            $allowed = [
                'branch_manager',
                'loan_officer',
                'credit_officer',
                'cashier',
                'accountant',
                'auditor',
            ];
        } elseif ($user->hasRole('branch_manager')) {
            $allowed = [
                'loan_officer',
                'credit_officer',
                'cashier',
                'accountant',
                'auditor',
            ];
        } else {
            $allowed = [];
        }

        return Role::where('guard_name', 'web')
            ->whereIn('name', $allowed)
            ->orderBy('name')
            ->pluck('name')
            ->all();
    }

    private function organisationOptions(): array
    {
        $user = auth()->user();

        if ($this->isGlobal($user)) {
            $regions = Region::where('is_active', true)->orderBy('name')->get();
            $areas = Area::where('is_active', true)->orderBy('name')->get();
            $branches = Branch::where('is_active', true)->orderBy('name')->get();
        } elseif ($user->hasRole('regional_manager')) {
            $regions = Region::whereKey($user->region_id)->get();
            $areas = Area::where('region_id', $user->region_id)
                ->where('is_active', true)->orderBy('name')->get();
            $branches = Branch::whereHas('area', fn ($q) =>
                $q->where('region_id', $user->region_id)
            )->where('is_active', true)->orderBy('name')->get();
        } elseif ($user->hasRole('area_manager')) {
            $regions = Region::whereKey($user->region_id)->get();
            $areas = Area::whereKey($user->area_id)->get();
            $branches = Branch::where('area_id', $user->area_id)
                ->where('is_active', true)->orderBy('name')->get();
        } else {
            $regions = Region::whereKey($user->region_id)->get();
            $areas = Area::whereKey($user->area_id)->get();
            $branches = Branch::whereKey($user->branch_id)->get();
        }

        return compact('regions', 'areas', 'branches');
    }

    private function organisationFor(string $role, Request $request): array
    {
        $actor = auth()->user();

        if ($role === 'super_admin' || $role === 'operations_manager') {
            if (! $this->isGlobal($actor)) {
                throw ValidationException::withMessages([
                    'role' => 'You cannot assign a Head Office role.',
                ]);
            }

            return [
                'region_id' => null,
                'area_id' => null,
                'branch_id' => null,
            ];
        }

        if ($role === 'regional_manager') {
            $region = Region::whereKey($request->region_id)
                ->where('is_active', true)
                ->firstOrFail();

            $this->assertRegionAccess($region->id);

            return [
                'region_id' => $region->id,
                'area_id' => null,
                'branch_id' => null,
            ];
        }

        if ($role === 'area_manager') {
            $area = Area::whereKey($request->area_id)
                ->where('is_active', true)
                ->firstOrFail();

            $this->assertRegionAccess($area->region_id);
            $this->assertAreaAccess($area->id);

            return [
                'region_id' => $area->region_id,
                'area_id' => $area->id,
                'branch_id' => null,
            ];
        }

        $branch = Branch::with('area')
            ->whereKey($request->branch_id)
            ->where('is_active', true)
            ->firstOrFail();

        if (! $branch->area) {
            throw ValidationException::withMessages([
                'branch_id' => 'This branch must be assigned to an area first.',
            ]);
        }

        $this->assertRegionAccess($branch->area->region_id);
        $this->assertAreaAccess($branch->area_id);
        $this->assertBranchAccess($branch->id);

        return [
            'region_id' => $branch->area->region_id,
            'area_id' => $branch->area_id,
            'branch_id' => $branch->id,
        ];
    }

    private function assertRegionAccess(int $regionId): void
    {
        $user = auth()->user();

        if ($this->isGlobal($user)) {
            return;
        }

        abort_unless(
            $user->region_id === $regionId,
            403,
            'You cannot manage staff outside your region.'
        );
    }

    private function assertAreaAccess(int $areaId): void
    {
        $user = auth()->user();

        if ($this->isGlobal($user) || $user->hasRole('regional_manager')) {
            return;
        }

        abort_unless(
            $user->area_id === $areaId,
            403,
            'You cannot manage staff outside your area.'
        );
    }

    private function assertBranchAccess(int $branchId): void
    {
        $user = auth()->user();

        if ($this->isGlobal($user)
            || $user->hasAnyRole(['regional_manager', 'area_manager'])) {
            return;
        }

        abort_unless(
            $user->branch_id === $branchId,
            403,
            'You cannot manage staff outside your branch.'
        );
    }

    private function validateStaff(Request $request, ?User $staff = null): array
    {
        $allowedRoles = $this->allowedRoles();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($staff?->id),
            ],
            'employee_number' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('users', 'employee_number')->ignore($staff?->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'job_title' => ['nullable', 'string', 'max:150'],
            'role' => ['required', 'string', Rule::in($allowedRoles)],
            'region_id' => ['nullable', 'integer', 'exists:regions,id'],
            'area_id' => ['nullable', 'integer', 'exists:areas,id'],
            'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
            'password' => [
                $staff ? 'nullable' : 'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        return $data;
    }

    public function index(Request $request)
    {
        $this->authorizePermission('view staff');

        $query = $this->staffQuery();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('employee_number', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->whereHas('roles', fn ($q) =>
                $q->where('name', $request->role)
            );
        }

        if ($request->status === 'active') {
            $query->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $staff = $query->latest()->paginate(15)->withQueryString();

        $base = $this->staffQuery();

        $stats = [
            'total' => (clone $base)->count(),
            'active' => (clone $base)->where('is_active', true)->count(),
            'inactive' => (clone $base)->where('is_active', false)->count(),
            'managers' => (clone $base)->whereHas('roles', fn ($q) =>
                $q->whereIn('name', [
                    'regional_manager',
                    'area_manager',
                    'branch_manager',
                ])
            )->count(),
        ];

        $roles = Role::where('guard_name', 'web')->orderBy('name')->get();

        return view('staff.index', compact('staff', 'stats', 'roles'));
    }

    public function create()
    {
        $this->authorizePermission('create staff');

        $roles = $this->allowedRoles();
        $options = $this->organisationOptions();

        return view('staff.form', [
            'staff' => null,
            'roles' => $roles,
            ...$options,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizePermission('create staff');

        $data = $this->validateStaff($request);
        $organisation = $this->organisationFor($data['role'], $request);

        DB::transaction(function () use ($data, $organisation) {
            $staff = new User();

            $staff->forceFill([
                'name' => $data['name'],
                'email' => $data['email'],
                'employee_number' => $data['employee_number'] ?? null,
                'phone' => $data['phone'] ?? null,
                'job_title' => $data['job_title'] ?? null,
                'password' => $data['password'],
                'is_active' => true,
                ...$organisation,
            ])->save();

            $staff->syncRoles([$data['role']]);
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Staff account created successfully.');
    }

    public function show(User $user)
    {
        $this->authorizePermission('view staff');

        $staff = $this->staffQuery()
            ->whereKey($user->id)
            ->firstOrFail();

        return view('staff.show', compact('staff'));
    }

    public function edit(User $user)
    {
        $this->authorizePermission('edit staff');

        $staff = $this->staffQuery()
            ->whereKey($user->id)
            ->firstOrFail();

        abort_if($staff->hasRole('super_admin') && ! auth()->user()->hasRole('super_admin'), 403);

        $roles = $this->allowedRoles();
        $options = $this->organisationOptions();

        return view('staff.form', [
            'staff' => $staff,
            'roles' => $roles,
            ...$options,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $this->authorizePermission('edit staff');

        $staff = $this->staffQuery()
            ->whereKey($user->id)
            ->firstOrFail();

        abort_if($staff->hasRole('super_admin') && ! auth()->user()->hasRole('super_admin'), 403);

        $data = $this->validateStaff($request, $staff);
        $organisation = $this->organisationFor($data['role'], $request);

        DB::transaction(function () use ($staff, $data, $organisation) {
            $values = [
                'name' => $data['name'],
                'email' => $data['email'],
                'employee_number' => $data['employee_number'] ?? null,
                'phone' => $data['phone'] ?? null,
                'job_title' => $data['job_title'] ?? null,
                ...$organisation,
            ];

            if (! empty($data['password'])) {
                $values['password'] = $data['password'];
            }

            $staff->forceFill($values)->save();
            $staff->syncRoles([$data['role']]);
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Staff details updated successfully.');
    }

    public function toggle(User $user)
    {
        $this->authorizePermission('edit staff');

        $staff = $this->staffQuery()
            ->whereKey($user->id)
            ->firstOrFail();

        abort_if($staff->id === auth()->id(), 422, 'You cannot deactivate your own account.');

        abort_if(
            $staff->hasRole('super_admin') && ! auth()->user()->hasRole('super_admin'),
            403
        );

        if ($staff->hasRole('super_admin') && $staff->is_active) {
            $activeAdmins = User::role('super_admin')
                ->where('is_active', true)
                ->count();

            abort_if($activeAdmins <= 1, 422, 'You cannot deactivate the last active Super Admin.');
        }

        $staff->forceFill([
            'is_active' => ! $staff->is_active,
        ])->save();

        return back()->with(
            'success',
            $staff->is_active
                ? 'Staff account activated.'
                : 'Staff account deactivated.'
        );
    }
}
