<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardScope
{
    // Add your own role names or columns here if they differ
    private const OFFICER_ROLES = ['officer', 'loan_officer', 'credit_officer', 'relationship_officer'];
    private const OFFICER_COLUMNS = ['loan_officer_id', 'officer_id', 'relationship_officer_id', 'assigned_officer_id'];
    private const CASHIER_COLUMNS = ['cashier_id', 'received_by', 'recorded_by', 'posted_by', 'created_by'];

    public array $filters = ['fields' => [], 'selected' => []];
    public array $branchIds = [];
    public bool $narrowed = false;          // true when a region, area or branch is selected

    private array $loanFilters = [];        // [loans column => user id]
    private ?int $cashierId = null;
    private bool $nothing = false;

    // $allowedIds comes from the controller, so nobody can filter outside their own scope
    public static function for(Request $request, array $allowedIds, bool $all): self
    {
        $scope = new self;

        // Loan officers get no filters
        if (! $all && $request->user()->hasAnyRole(self::OFFICER_ROLES)) {
            $scope->branchIds = $allowedIds;

            return $scope;
        }

        $branches = DB::table('branches')
            ->leftJoin('areas', 'areas.id', '=', 'branches.area_id')
            ->whereIn('branches.id', $allowedIds)
            ->orderBy('branches.name')
            ->get(['branches.id', 'branches.name', 'branches.area_id', 'areas.region_id']);

        $pick = function (string $key, string $label, array $options) use ($scope, $request) {
            $scope->filters['fields'][$key] = compact('label', 'options');
            $value = (int) $request->query($key);

            return isset($options[$value]) ? $scope->filters['selected'][$key] = $value : null;
        };

        $region = $all
            ? $pick('region', 'Region', DB::table('regions')->orderBy('name')->pluck('name', 'id')->all())
            : null;
        if ($region) $branches = $branches->where('region_id', $region);

        // Area: for users who cover more than one
        $areaIds = $branches->pluck('area_id')->filter()->unique();
        $area = $areaIds->isNotEmpty() && ($all || $areaIds->count() > 1)
            ? $pick('area', 'Area', DB::table('areas')->whereIn('id', $areaIds->all())
                ->orderBy('name')->pluck('name', 'id')->all())
            : null;
        if ($area) $branches = $branches->where('area_id', $area);

        $unassigned = $branches->whereNull('area_id')->count();
        if ($all && ! $region && ! $area && $unassigned) {
            $scope->filters['notice'] = "Branches with no area: $unassigned. They will not appear under any area.";
        }

        // Always offered unless the user belongs to one branch
        $branch = $all || ! $request->user()->branch_id
            ? $pick('branch', 'Branch', $branches->pluck('name', 'id')->all())
            : null;
        $visible = $branch ? [$branch] : $branches->pluck('id')->all();
        $scope->narrowed = $region || $area || $branch;

        $staff = function (array $roles) use ($visible) {
            return User::whereHas('roles', fn ($q) => $q->whereIn('name', $roles))
                ->whereIn('branch_id', $visible)->orderBy('name')->pluck('name', 'id')->all();
        };

        if ($officer = $pick('officer', 'Loan officer', $staff(self::OFFICER_ROLES))) {
            if ($column = self::column('loans', self::OFFICER_COLUMNS)) {
                $scope->loanFilters[$column] = $officer;
            } else {
                $scope->nothing = true;
                $scope->filters['notice'] = 'No officer column found on loans. Columns: '
                    . implode(', ', Schema::getColumnListing('loans'));
            }
        }

        $scope->branchIds = array_values($visible);

        return $scope;
    }

    // Limits loans, customers and applications to the chosen officer
    public function apply($query, string $table): void
    {
        if (! in_array($table, ['loans', 'customers', 'loan_applications'])) return;

        if ($this->nothing) {
            $query->whereRaw('1 = 0');
            return;
        }

        foreach ($this->loanFilters as $column => $userId) {
            $key = $table === 'customers' ? 'id' : 'customer_id';

            if (Schema::hasColumn($table, $column)) {
                $query->where("$table.$column", $userId);
            } elseif (Schema::hasColumn($table, $key) && Schema::hasColumn('loans', 'customer_id')) {
                $query->whereIn("$table.$key", DB::table('loans')->where($column, $userId)
                    ->whereNotNull('customer_id')->select('customer_id'));
            } else {
                $query->whereRaw('1 = 0');
            }
        }
    }

    public function applyCashier($query): void
    {
        if (! $this->cashierId) return;

        $column = self::column('loan_repayments', self::CASHIER_COLUMNS);
        $column
            ? $query->where("loan_repayments.$column", $this->cashierId)
            : $query->whereRaw('1 = 0');
    }

    private static function column(string $table, array $names): ?string
    {
        return collect($names)->first(fn ($name) => Schema::hasColumn($table, $name));
    }
}