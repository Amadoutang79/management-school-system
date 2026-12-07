<?php

namespace App\Http\Controllers;

use App\Models\FeePayment;
use App\Models\Expense;
use App\Models\SchoolFee;
use App\Models\SchoolYear;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function index(): View
    {
        $fees = SchoolFee::with(['classroom', 'schoolYear'])
            ->withSum('payments as collected', 'amount')
            ->orderBy('name')
            ->get()
            ->map(function (SchoolFee $fee): array {
                $studentsCount = Student::where('status', 'active')
                    ->when($fee->classroom_id, fn ($query, $classroomId) => $query->where('classroom_id', $classroomId))
                    ->count();
                $collected = (float) ($fee->collected ?? 0);

                return [
                    'id' => $fee->id,
                    'name' => $fee->name,
                    'classroom' => $fee->classroom?->name ?? 'Toutes les classes',
                    'school_year' => $fee->schoolYear?->name ?? '—',
                    'amount' => (float) $fee->amount,
                    'collected' => $collected,
                    'balance' => max(0, ((float) $fee->amount * $studentsCount) - $collected),
                    'due_on' => $fee->due_on?->format('d/m/Y') ?? '—',
                ];
            });

        $payments = FeePayment::with(['fee', 'student'])
            ->latest('paid_at')
            ->paginate(20);

        return view('finance.index', [
            'fees' => $fees,
            'payments' => $payments,
            'totalCollected' => FeePayment::sum('amount'),
            'totalOutstanding' => $fees->sum('balance'),
            'totalExpenses' => Expense::sum('amount'),
        ]);
    }

    public function createFee(): View
    {
        return view('finance.fee-form', [
            'classrooms' => Classroom::orderBy('name')->pluck('name', 'id'),
            'schoolYears' => SchoolYear::orderByDesc('starts_on')->pluck('name', 'id'),
        ]);
    }

    public function storeFee(Request $request): RedirectResponse
    {
        SchoolFee::create($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
            'school_year_id' => ['nullable', 'exists:school_years,id'],
            'due_on' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]));

        return redirect()->route('finance.index')->with('status', 'Frais scolaire ajouté.');
    }

    public function createPayment(): View
    {
        return view('finance.payment-form', [
            'fees' => SchoolFee::with('classroom')->orderBy('name')->get(),
            'students' => Student::where('status', 'active')->orderBy('name')->get(['id', 'name', 'classroom_id']),
            'methods' => FeePayment::METHODS,
        ]);
    }

    public function storePayment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'school_fee_id' => ['required', 'exists:school_fees,id'],
            'student_id' => ['required', 'exists:students,id'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'paid_at' => ['required', 'date'],
            'method' => ['required', 'in:'.implode(',', array_keys(FeePayment::METHODS))],
            'reference' => ['nullable', 'string', 'max:255'],
        ]);

        $payment = DB::transaction(function () use ($data, $request): FeePayment {
            $fee = SchoolFee::whereKey($data['school_fee_id'])->lockForUpdate()->firstOrFail();
            $student = Student::whereKey($data['student_id'])->lockForUpdate()->firstOrFail();

            if ($fee->classroom_id !== null && $student->classroom_id !== $fee->classroom_id) {
                throw ValidationException::withMessages([
                    'student_id' => 'Cet élève n’appartient pas à la classe associée à ces frais.',
                ]);
            }

            $paid = (float) $fee->payments()->where('student_id', $student->id)->sum('amount');
            $remaining = max(0, (float) $fee->amount - $paid);

            if ((float) $data['amount'] > $remaining + 0.00001) {
                throw ValidationException::withMessages([
                    'amount' => 'Le paiement dépasse le solde restant de '.number_format($remaining, 2, ',', ' ' ).'.',
                ]);
            }

            return FeePayment::create([
                ...$data,
                'received_by' => $request->user()->id,
            ]);
        });

        return redirect()->route('finance.receipt', $payment)->with('status', 'Paiement enregistré.');
    }

    public function receipt(FeePayment $payment): View
    {
        return view('finance.receipt', [
            'payment' => $payment->load(['fee.schoolYear', 'fee.classroom', 'student', 'receivedBy']),
        ]);
    }
}
