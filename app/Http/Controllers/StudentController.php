<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        $rows = Student::with('classroom')->orderBy('name')->paginate(15)->through(
            fn (Student $student) => [
                'name' => $student->name,
                'registration_number' => $student->registration_number ?: '—',
                'email' => $student->email ?: '—',
                'phone' => $student->phone ?: '—',
                'classroom' => $student->classroom?->name ?: '—',
                'status' => ucfirst($student->status),
                'edit_url' => route('students.edit', $student),
                'delete_url' => route('students.destroy', $student),
            ]
        );

        return view('school.index', [
            'title' => 'Élèves',
            'createRoute' => 'students.create',
            'columns' => [
                'registration_number' => 'Matricule',
                'name' => 'Nom',
                'email' => 'Courriel',
                'phone' => 'Téléphone',
                'classroom' => 'Classe',
                'status' => 'Statut',
            ],
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return $this->form(new Student(), 'students.store', 'POST');
    }

    public function store(Request $request): RedirectResponse
    {
        Student::create($this->validated($request));

        return redirect()->route('students.index')->with('status', 'Élève ajouté.');
    }

    public function edit(Student $student): View
    {
        return $this->form($student, 'students.update', 'PUT');
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $student->update($this->validated($request, $student));

        return redirect()->route('students.index')->with('status', 'Élève modifié.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('students.index')->with('status', 'Élève supprimé.');
    }

    private function validated(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('students')->ignore($student)],
            'phone' => ['nullable', 'string', 'max:30'],
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:female,male'],
            'address' => ['nullable', 'string', 'max:2000'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'guardian_phone' => ['nullable', 'string', 'max:30'],
            'guardian_email' => ['nullable', 'email', 'max:255'],
            'status' => ['sometimes', 'required', 'in:active,inactive,transferred'],
        ]);
    }

    private function form(Student $student, string $route, string $method): View
    {
        return view('school.form', [
            'title' => $student->exists ? 'Modifier un élève' : 'Ajouter un élève',
            'action' => $student->exists ? route($route, $student) : route($route),
            'method' => $method,
            'record' => $student,
            'fields' => [
                'name' => ['label' => 'Nom complet', 'type' => 'text', 'required' => true],
                'email' => ['label' => 'Courriel', 'type' => 'email'],
                'phone' => ['label' => 'Téléphone', 'type' => 'text'],
                'classroom_id' => [
                    'label' => 'Classe',
                    'type' => 'select',
                    'options' => Classroom::orderBy('name')->pluck('name', 'id')->all(),
                ],
                'birth_date' => ['label' => 'Date de naissance', 'type' => 'date'],
                'gender' => [
                    'label' => 'Sexe',
                    'type' => 'select',
                    'options' => ['female' => 'Fille', 'male' => 'Garçon'],
                ],
                'address' => ['label' => 'Adresse', 'type' => 'text'],
                'guardian_name' => ['label' => 'Nom du parent ou tuteur', 'type' => 'text'],
                'guardian_phone' => ['label' => 'Téléphone du parent ou tuteur', 'type' => 'text'],
                'guardian_email' => ['label' => 'Courriel du parent ou tuteur', 'type' => 'email'],
                'status' => [
                    'label' => 'Statut',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['active' => 'Actif', 'inactive' => 'Inactif', 'transferred' => 'Transféré'],
                ],
            ],
        ]);
    }
}
