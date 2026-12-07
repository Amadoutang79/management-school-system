<?php

namespace App\Http\Controllers;

use App\Models\PayrollPayment;
use App\Models\StaffMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PayrollController extends Controller
{
    public function index(): View
    {
        $payments = PayrollPayment::with(['staffMember', 'recordedBy'])
            ->orderByDesc('pay_period')
            ->orderBy('staff_member_id')
            ->paginate(25);

        return view('payroll.index', [
            'payments' => $payments,
            'pendingTotal' => PayrollPayment::where('status', 'pending')->sum('net_salary'),
        ]);
    }

    public function create(): View
    {
        return view('payroll.form', [
            'staffMembers' => StaffMember::where('status', 'active')->orderBy('name')->get(),
            'methods' => PayrollPayment::METHODS,
            'period' => now()->format('Y-m'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'staff_member_id' => ['required', 'exists:staff_members,id,status,active'],
            'pay_period' => ['required', 'date_format:Y-m'],
            'gross_salary' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'deductions' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'reference' => ['nullable', 'string', 'max:255'],
        ]);

        $deductions = (float) ($data['deductions'] ?? 0);
        $grossSalary = (float) $data['gross_salary'];
        if ($deductions > $grossSalary) {
            throw ValidationException::withMessages([
                'deductions' => 'Les retenues ne peuvent pas dépasser le salaire brut.',
            ]);
        }

        DB::transaction(function () use ($data, $deductions, $grossSalary, $request): void {
            StaffMember::whereKey($data['staff_member_id'])->lockForUpdate()->firstOrFail();

            $duplicate = PayrollPayment::where('staff_member_id', $data['staff_member_id'])
                ->where('pay_period', $data['pay_period'])
                ->exists();
            if ($duplicate) {
                throw ValidationException::withMessages([
                    'pay_period' => 'Une fiche de paie existe déjà pour ce membre et cette période.',
                ]);
            }

            PayrollPayment::create([
                ...$data,
                'deductions' => $deductions,
                'net_salary' => $grossSalary - $deductions,
                'status' => 'pending',
                'recorded_by' => $request->user()->id,
            ]);
        });

        return redirect()->route('payroll.index')->with('status', 'Fiche de paie enregistrée.');
    }

    public function markPaid(Request $request, PayrollPayment $payment): RedirectResponse
    {
        if ($payment->status !== 'pending') {
            throw ValidationException::withMessages([
                'payment' => 'Cette fiche de paie n’est pas en attente de règlement.',
            ]);
        }

        $data = $request->validate([
            'paid_on' => ['required', 'date'],
            'payment_method' => ['required', 'in:'.implode(',', array_keys(PayrollPayment::METHODS))],
            'reference' => ['nullable', 'string', 'max:255'],
        ]);

        $updated = PayrollPayment::whereKey($payment->id)
            ->where('status', 'pending')
            ->update([
                ...$data,
                'status' => 'paid',
                'recorded_by' => $request->user()->id,
                'updated_at' => now(),
            ]);

        if ($updated !== 1) {
            throw ValidationException::withMessages([
                'payment' => 'Cette fiche de paie a déjà été réglée.',
            ]);
        }

        return redirect()->route('payroll.index')->with('status', 'Paiement du salaire confirmé.');
    }
}
