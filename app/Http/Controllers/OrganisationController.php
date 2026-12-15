<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\Area;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrganisationController extends Controller
{
    private function configFor(string $type): array
    {
        $config = [
            'regions' => [
                'model' => Region::class,
                'title' => 'Regions',
                'singular' => 'Region',
                'permission' => 'regions',
                'manager_role' => 'regional_manager',
                'manager_label' => 'Regional Manager',
                'manager_column' => 'region_id',
                'manager_relationship' => 'regionManager',
            ],
            'areas' => [
                'model' => Area::class,
                'title' => 'Areas',
                'singular' => 'Area',
                'permission' => 'areas',
                'manager_role' => 'area_manager',
                'manager_label' => 'Area Manager',
                'manager_column' => 'area_id',
                'manager_relationship' => 'areaManager',
            ],
            'branches' => [
                'model' => Branch::class,
                'title' => 'Branches',
                'singular' => 'Branch',
                'permission' => 'branches',
                'manager_role' => 'branch_manager',
                'manager_label' => 'Branch Manager',
                'manager_column' => 'branch_id',
                'manager_relationship' => 'branchManager',
            ],
        ];

        abort_unless(isset($config[$type]), 404);

        return $config[$type];
    }

    private function isGlobalAdmin(User $user): bool
    {
        return $user->hasAnyRole([
            'super_admin',
            'operations_manager',
        ]);
    }

    private function authorizeView(User $user, string $type): void
    {
        $config = $this->configFor($type);

        abort_unless(
            $user->can('view '.$config['permission']),
            403
        );
    }

    private function authorizeManage(
        User $user,
        string $type,
        string $action
    ): void {
        $config = $this->configFor($type);

        abort_unless(
            $this->isGlobalAdmin($user)
            && $user->can($action.' '.$config['permission']),
            403
        );
    }

    /**
     * Restrict records according to the user's organisation assignment.
     */
    private function scopedQuery(User $user, string $type)
    {
        $config = $this->configFor($type);
        $model = $config['model'];

        $query = $model::query();

        if ($this->isGlobalAdmin($user)) {
            return $query;
        }

        if ($type === 'regions') {
            if ($user->hasRole('regional_manager')) {
                return $query->whereKey($user->region_id);
            }

            abort(403);
        }

        if ($type === 'areas') {
            if ($user->hasRole('regional_manager')) {
                return $query->where('region_id', $user->region_id);
            }

            if ($user->hasRole('area_manager')) {
                return $query->whereKey($user->area_id);
            }

            abort(403);
        }

        if ($type === 'branches') {
            if ($user->hasRole('regional_manager')) {
                return $query->whereHas('area', function ($q) use ($user) {
                    $q->where('region_id', $user->region_id);
                });
            }

            if ($user->hasRole('area_manager')) {
                return $query->where('area_id', $user->area_id);
            }

            abort(403);
        }

        abort(403);
    }

    /**
     * Retrieve the assigned manager using the model relationship.
     *
     * The foreign key is authoritative. Parent IDs are not used to
     * determine whether a manager is attached to a particular record.
     */
    private function managerFor($record, string $type): ?User
    {
        $config = $this->configFor($type);

        $relationship = $config['manager_relationship'];
        $column = $config['manager_column'];
        $role = $config['manager_role'];

        // First use the explicit relationship defined on the model.
        if (method_exists($record, $relationship)) {
            $manager = $record->{$relationship}()
                ->with('roles')
                ->first();

            if ($manager) {
                return $manager;
            }
        }

        // Fallback for existing assignments that may have inconsistent
        // parent organisation IDs.
        return User::role($role)
            ->where($column, $record->id)
            ->with('roles')
            ->first();
    }

    /**
     * Retrieve managers who are unassigned or already assigned
     * to the organisation currently being edited.
     */
    private function managerOptions(string $type, $record = null)
    {
        $config = $this->configFor($type);

        $role = $config['manager_role'];
        $column = $config['manager_column'];

        return User::role($role)
            ->where(function ($query) use ($record, $column) {
                $query->where(function ($q) {
                    $q->whereNull('region_id')
                        ->whereNull('area_id')
                        ->whereNull('branch_id');
                });

                if ($record) {
                    $query->orWhere($column, $record->id);
                }
            })
            ->orderBy('name')
            ->get();
    }

    /**
     * Retrieve parent organisation options.
     */
    private function parentOptions(string $type)
    {
        if ($type === 'areas') {
            return Region::where('is_active', true)
                ->orderBy('name')
                ->get();
        }

        if ($type === 'branches') {
            return Area::with('region')
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        }

        return collect();
    }

    /**
     * Validate that a manager is not already assigned to another
     * organisation of the same level.
     */
    private function validateManagerAvailability(
        int $managerId,
        string $type,
        ?int $recordId = null
    ): void {
        $config = $this->configFor($type);

        $manager = User::role($config['manager_role'])
            ->whereKey($managerId)
            ->first();

        if (!$manager) {
            throw ValidationException::withMessages([
                'manager_id' => 'Select a user with the correct manager role.',
            ]);
        }

        $column = $config['manager_column'];

        $currentAssignment = $manager->{$column};

        if (
            $currentAssignment !== null
            && (int) $currentAssignment !== (int) $recordId
        ) {
            throw ValidationException::withMessages([
                'manager_id' => 'This manager is already assigned to another '.$config['singular'].'.',
            ]);
        }

        // A manager with no assignment in this level must not have
        // stale organisation assignments from another level.
        if ($currentAssignment === null) {
            $otherAssignments = collect([
                $manager->region_id,
                $manager->area_id,
                $manager->branch_id,
            ])->filter(fn ($value) => $value !== null);

            if ($otherAssignments->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'manager_id' => 'This manager has an existing organisation assignment. Resolve it before assigning them here.',
                ]);
            }
        }
    }

    /**
     * Assign or release an organisation manager.
     */
    private function assignManager(
        $record,
        string $type,
        ?int $managerId
    ): void {
        $config = $this->configFor($type);

        $role = $config['manager_role'];
        $column = $config['manager_column'];

        // Find the previous manager by the organisation's direct
        // foreign key, even if parent IDs are inconsistent.
        $previous = User::role($role)
            ->where($column, $record->id)
            ->first();

        if ($previous && (int) $previous->id !== (int) $managerId) {
            $previous->forceFill([
                'region_id' => null,
                'area_id' => null,
                'branch_id' => null,
            ])->save();
        }

        if (!$managerId) {
            return;
        }

        $manager = User::role($role)
            ->whereKey($managerId)
            ->firstOrFail();

        $values = [
            'region_id' => null,
            'area_id' => null,
            'branch_id' => null,
        ];

        if ($type === 'regions') {
            $values['region_id'] = $record->id;
        } elseif ($type === 'areas') {
            $values['region_id'] = $record->region_id;
            $values['area_id'] = $record->id;
        } else {
            $record->loadMissing('area');

            if (!$record->area) {
                throw ValidationException::withMessages([
                    'area_id' => 'The selected branch must belong to a valid area.',
                ]);
            }

            $values['region_id'] = $record->area->region_id;
            $values['area_id'] = $record->area_id;
            $values['branch_id'] = $record->id;
        }

        // forceFill is intentional because these organisation
        // assignment columns are managed by this controller.
        $manager->forceFill($values)->save();
    }

    public function index(Request $request, string $type)
    {
        $config = $this->configFor($type);
        $user = $request->user();

        $this->authorizeView($user, $type);

        $query = $this->scopedQuery($user, $type);

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where(
                'is_active',
                $request->status === 'active'
            );
        }

        if ($type === 'regions') {
            $query->with(['regionManager'])
                ->withCount(['areas', 'users']);
        } elseif ($type === 'areas') {
            $query->with(['region', 'areaManager'])
                ->withCount(['branches', 'users']);
        } else {
            $query->with(['area.region', 'branchManager'])
                ->withCount('users');
        }

        $records = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $statsQuery = $this->scopedQuery($user, $type);

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'active' => (clone $statsQuery)->where('is_active', true)->count(),
            'inactive' => (clone $statsQuery)->where('is_active', false)->count(),
        ];

        return view('organisation.index', compact(
            'type',
            'config',
            'records',
            'stats'
        ));
    }

    public function create(Request $request, string $type)
    {
        $config = $this->configFor($type);

        $this->authorizeManage($request->user(), $type, 'create');

        return view('organisation.form', [
            'type' => $type,
            'config' => $config,
            'record' => null,
            'parents' => $this->parentOptions($type),
            'managers' => $this->managerOptions($type),
            'assignedManager' => null,
        ]);
    }

    public function store(Request $request, string $type)
    {
        $config = $this->configFor($type);

        $this->authorizeManage($request->user(), $type, 'create');

        $data = $this->validateRecord($request, $type);

        DB::transaction(function () use ($data, $type, $config) {
            $managerId = $data['manager_id'] ?? null;

            unset($data['manager_id']);

            $record = $config['model']::create($data);

            $this->assignManager($record, $type, $managerId);
        });

        return redirect()
            ->route($type.'.index')
            ->with('success', $config['singular'].' created successfully.');
    }

    public function show(Request $request, int $record, string $type)
    {
        $config = $this->configFor($type);

        $this->authorizeView($request->user(), $type);

        $item = $this->scopedQuery($request->user(), $type)
            ->withTrashed()
            ->findOrFail($record);

        if ($type === 'regions') {
            $item->load([
                'areas',
                'regionManager.roles',
            ]);
        } elseif ($type === 'areas') {
            $item->load([
                'region',
                'branches',
                'areaManager.roles',
            ]);
        } else {
            $item->load([
                'area.region',
                'branchManager.roles',
            ]);
        }

        $manager = $this->managerFor($item, $type);

        return view('organisation.show', [
            'type' => $type,
            'config' => $config,
            'record' => $item,
            'manager' => $manager,
        ]);
    }

    public function edit(Request $request, int $record, string $type)
    {
        $config = $this->configFor($type);

        $this->authorizeManage($request->user(), $type, 'edit');

        $item = $this->scopedQuery($request->user(), $type)
            ->findOrFail($record);

        return view('organisation.form', [
            'type' => $type,
            'config' => $config,
            'record' => $item,
            'parents' => $this->parentOptions($type),
            'managers' => $this->managerOptions($type, $item),
            'assignedManager' => $this->managerFor($item, $type),
        ]);
    }

    public function update(Request $request, int $record, string $type)
    {
        $config = $this->configFor($type);

        $this->authorizeManage($request->user(), $type, 'edit');

        $item = $this->scopedQuery($request->user(), $type)
            ->findOrFail($record);

        $data = $this->validateRecord($request, $type, $item->id);

        DB::transaction(function () use ($data, $item, $type) {
            $managerId = $data['manager_id'] ?? null;

            unset($data['manager_id']);

            $item->update($data);

            $freshItem = $item->fresh();

            if ($type === 'branches') {
                $freshItem->load('area');
            }

            $this->assignManager($freshItem, $type, $managerId);
        });

        return redirect()
            ->route($type.'.index')
            ->with('success', $config['singular'].' updated successfully.');
    }

    public function toggle(Request $request, int $record, string $type)
    {
        $config = $this->configFor($type);

        $this->authorizeManage($request->user(), $type, 'edit');

        $item = $this->scopedQuery($request->user(), $type)
            ->findOrFail($record);

        $item->update([
            'is_active' => !$item->is_active,
        ]);

        return back()->with(
            'success',
            $config['singular'].' status updated.'
        );
    }

    public function destroy(Request $request, int $record, string $type)
    {
        $config = $this->configFor($type);

        $this->authorizeManage($request->user(), $type, 'delete');

        $item = $this->scopedQuery($request->user(), $type)
            ->findOrFail($record);

        $hasChildren = match ($type) {
            'regions' => $item->areas()->exists(),
            'areas' => $item->branches()->exists(),
            default => false,
        };

        $hasUsers = $item->users()->exists();

        if ($hasChildren || $hasUsers) {
            return back()->with(
                'error',
                'This record cannot be deleted while it has linked records or assigned staff. Deactivate it instead.'
            );
        }

        $item->delete();

        return redirect()
            ->route($type.'.index')
            ->with('success', $config['singular'].' deleted successfully.');
    }

    /**
     * Validate organisation data and manager assignments.
     */
    private function validateRecord(
        Request $request,
        string $type,
        ?int $ignoreId = null
    ): array {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique($type, 'code')->ignore($ignoreId),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'manager_id' => ['nullable', 'integer'],
            'is_active' => ['required', 'boolean'],
        ];

        if ($type === 'areas') {
            $rules['region_id'] = [
                'required',
                'exists:regions,id',
            ];
        }

        if ($type === 'branches') {
            $rules += [
                'area_id' => ['required', 'exists:areas,id'],
                'phone' => ['nullable', 'string', 'max:30'],
                'email' => ['nullable', 'email', 'max:255'],
                'address' => ['nullable', 'string', 'max:255'],
                'city' => ['nullable', 'string', 'max:100'],
            ];
        }

        $data = $request->validate($rules);

        if (!empty($data['manager_id'])) {
            $this->validateManagerAvailability(
                (int) $data['manager_id'],
                $type,
                $ignoreId
            );
        }

        if ($type === 'branches') {
            $area = Area::findOrFail($data['area_id']);

            if (!$area->is_active) {
                throw ValidationException::withMessages([
                    'area_id' => 'You cannot assign a branch to an inactive area.',
                ]);
            }
        }

        if ($type === 'areas') {
            $region = Region::findOrFail($data['region_id']);

            if (!$region->is_active) {
                throw ValidationException::withMessages([
                    'region_id' => 'You cannot assign an area to an inactive region.',
                ]);
            }
        }

        return $data;
    }
}
