<?php

namespace App\Http\Controllers;

use App\Models\AdmissionApplication;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdmissionController extends Controller
{
    public function index(): View
    {
        return view('admissions.index', [
            'applications' => AdmissionApplication::with(['classroom', 'student'])
                ->latest()
                ->paginate(20),
            'statuses' => AdmissionApplication::STATUSES,
        ]);
    }

    public function create(): View
    {
        return view('admissions.create', [
            'classrooms' => Classroom::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        AdmissionApplication::create($request->validate([
            'student_name' => ['required', 'string', 'max:255'],
            'birth_date' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:female,male'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('students', 'email')],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:2000'],
            'guardian_name' => ['required', 'string', 'max:255'],
            'guardian_phone' => ['required', 'string', 'max:30'],
            'guardian_email' => ['nullable', 'email', 'max:255'],
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
        ]));

        return redirect()->route('admissions.index')->with('status', 'Dossier d’admission enregistré.');
    }

    public function approve(AdmissionApplication $admission): RedirectResponse
    {
        DB::transaction(function () use ($admission): void {
            $admission = AdmissionApplication::whereKey($admission->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $this->ensurePending($admission);

            $student = Student::create([
                'name' => $admission->student_name,
                'email' => $admission->email,
                'phone' => $admission->phone,
                'classroom_id' => $admission->classroom_id,
                'birth_date' => $admission->birth_date,
                'gender' => $admission->gender,
                'address' => $admission->address,
                'guardian_name' => $admission->guardian_name,
                'guardian_phone' => $admission->guardian_phone,
                'guardian_email' => $admission->guardian_email,
                'status' => 'active',
            ]);

            $admission->update([
                'status' => 'approved',
                'student_id' => $student->id,
            ]);
        });

        return redirect()->route('admissions.index')->with('status', 'Admission acceptée et élève inscrit.');
    }

    public function reject(AdmissionApplication $admission): RedirectResponse
    {
        DB::transaction(function () use ($admission): void {
            $admission = AdmissionApplication::whereKey($admission->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $this->ensurePending($admission);
            $admission->update(['status' => 'rejected']);
        });

        return redirect()->route('admissions.index')->with('status', 'Demande d’admission refusée.');
    }

    private function ensurePending(AdmissionApplication $admission): void
    {
        if ($admission->status !== 'pending') {
            throw ValidationException::withMessages([
                'admission' => 'Ce dossier a déjà été traité.',
            ]);
        }
    }
}
