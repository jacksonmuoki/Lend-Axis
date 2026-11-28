<?php

namespace App\Http\Controllers;

use App\Models\Guarantor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GuarantorApprovalController extends Controller
{
    private function isGlobalAdmin($user): bool
    {
        return $user->hasAnyRole(['super_admin', 'operations_manager']);
    }

    private function authorizeApprovalAccess(Request $request, string $permission): void
    {
        abort_unless(
            $request->user()->can($permission) || $this->isGlobalAdmin($request->user()),
            403,
            'You are not authorized to perform this action.'
        );
    }

    private function accessibleGuarantors($user)
    {
        $query = Guarantor::query()
            ->with([
                'customer.branch.area.region',
                'customer.loanOfficer',
                'registeredGuarantor',
                'createdBy',
                'approvedBy',
                'rejectedBy',
            ]);

        if ($this->isGlobalAdmin($user)) {
            return $query;
        }

        if ($user->hasRole('regional_manager')) {
            return $query->whereHas('customer.branch.area', function ($q) use ($user) {
                $q->where('region_id', $user->region_id);
            });
        }

        if ($user->hasRole('area_manager')) {
            return $query->whereHas('customer.branch', function ($q) use ($user) {
                $q->where('area_id', $user->area_id);
            });
        }

        abort_unless($user->branch_id, 403, 'Your account has no branch assigned.');

        $query->whereHas('customer', function ($q) use ($user) {
            $q->where('branch_id', $user->branch_id);
        });

        return $query;
    }

    public function index(Request $request)
    {
        $this->authorizeApprovalAccess($request, 'view guarantor approvals');

        $query = $this->accessibleGuarantors($request->user());

        $pendingCount = (clone $query)->where('status', 'pending')->count();
        $approvedCount = (clone $query)->where('status', 'active')->count();
        $rejectedCount = (clone $query)->where('status', 'rejected')->count();

        $guarantors = (clone $query)
            ->where('status', 'pending')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('guarantors.approvals.index', compact(
            'guarantors',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    public function approve(Request $request, Guarantor $guarantor)
    {
        $this->authorizeApprovalAccess($request, 'approve guarantors');

        $record = $this->accessibleGuarantors($request->user())
            ->whereKey($guarantor->id)
            ->firstOrFail();

        if ($record->created_by === $request->user()->id) {
            throw ValidationException::withMessages([
                'approval' => 'You cannot approve a guarantor registration that you created.',
            ]);
        }

        DB::transaction(function () use ($record, $request) {
            $locked = Guarantor::whereKey($record->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== 'pending') {
                throw ValidationException::withMessages([
                    'approval' => 'This guarantor is no longer pending approval.',
                ]);
            }

            $locked->forceFill([
                'status' => 'active',
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
                'rejected_by' => null,
                'rejection_reason' => null,
            ])->save();
        });

        return back()->with('success', 'Guarantor approved successfully.');
    }

    public function reject(Request $request, Guarantor $guarantor)
    {
        $this->authorizeApprovalAccess($request, 'approve guarantors');

        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        $record = $this->accessibleGuarantors($request->user())
            ->whereKey($guarantor->id)
            ->firstOrFail();

        if ($record->created_by === $request->user()->id) {
            throw ValidationException::withMessages([
                'approval' => 'You cannot reject a guarantor registration that you created.',
            ]);
        }

        DB::transaction(function () use ($record, $request, $data) {
            $locked = Guarantor::whereKey($record->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== 'pending') {
                throw ValidationException::withMessages([
                    'approval' => 'This guarantor is no longer pending approval.',
                ]);
            }

            $locked->forceFill([
                'status' => 'rejected',
                'rejected_by' => $request->user()->id,
                'rejection_reason' => $data['rejection_reason'],
                'approved_by' => null,
                'approved_at' => null,
            ])->save();
        });

        return back()->with('success', 'Guarantor rejected successfully.');
    }
}
