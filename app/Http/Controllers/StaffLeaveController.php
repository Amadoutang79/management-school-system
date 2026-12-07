<?php

namespace App\Http\Controllers;

use App\Models\StaffLeave;
use App\Models\StaffMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StaffLeaveController extends Controller
{
    public function index(): View
    {
        return view('staff-leaves.index', [
            'leaves' => StaffLeave::with(['staffMember', 'reviewedBy'])
                ->orderByRaw("CASE status WHEN 'pending' THEN 0 ELSE 1 END")
                ->orderByDesc('starts_on')
                ->paginate(25),
        ]);
    }

    public function create(): View
    {
        return view('staff-leaves.form', [
            'staffMembers' => StaffMember::orderBy('name')->pluck('name', 'id'),
            'types' => StaffLeave::TYPES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'staff_member_id' => ['required', 'exists:staff_members,id,status,active'],
            'leave_type' => ['required', 'in:'.implode(',', array_keys(StaffLeave::TYPES))],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after_or_equal:starts_on'],
            'reason' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($data): void {
            StaffMember::whereKey($data['staff_member_id'])->lockForUpdate()->firstOrFail();
            $this->ensureNoOverlap($data);

            StaffLeave::create([
                ...$data,
                'status' => 'pending',
            ]);
        });

        return redirect()->route('staff-leaves.index')->with('status', 'Demande de congé enregistrée.');
    }

    public function decide(Request $request, StaffLeave $staffLeave): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
        ]);

        if ($staffLeave->status !== 'pending') {
            throw ValidationException::withMessages([
                'leave' => 'Cette demande a déjà été traitée.',
            ]);
        }

        DB::transaction(function () use ($staffLeave, $data, $request): void {
            $leave = StaffLeave::whereKey($staffLeave->id)->lockForUpdate()->firstOrFail();
            if ($leave->status !== 'pending') {
                throw ValidationException::withMessages([
                    'leave' => 'Cette demande a déjà été traitée.',
                ]);
            }

            if ($data['status'] === 'approved') {
                StaffMember::whereKey($leave->staff_member_id)->lockForUpdate()->firstOrFail();
                $this->ensureNoOverlap([
                    'staff_member_id' => $leave->staff_member_id,
                    'starts_on' => $leave->starts_on->toDateString(),
                    'ends_on' => $leave->ends_on->toDateString(),
                ], $leave);
            }

            $leave->update([
                'status' => $data['status'],
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);
        });

        return redirect()->route('staff-leaves.index')->with('status', 'Demande de congé mise à jour.');
    }

    private function ensureNoOverlap(array $data, ?StaffLeave $except = null): void
    {
        $conflict = StaffLeave::where('staff_member_id', $data['staff_member_id'])
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('starts_on', '<=', $data['ends_on'])
            ->whereDate('ends_on', '>=', $data['starts_on'])
            ->when($except, fn ($query) => $query->where('id', '!=', $except->id))
            ->exists();

        if ($conflict) {
            throw ValidationException::withMessages([
                'starts_on' => 'Une autre demande en attente ou approuvée chevauche ces dates.',
            ]);
        }
    }
}
