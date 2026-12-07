<?php

namespace App\Http\Controllers;

use App\Models\Guardian;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GuardianController extends Controller
{
    public function index(): View
    {
        $rows = Guardian::with('students')->orderBy('name')->paginate(15)->through(
            fn (Guardian $guardian) => [
                'name' => $guardian->name,
                'phone' => $guardian->phone ?: '—',
                'email' => $guardian->email ?: '—',
                'students' => $guardian->students->pluck('name')->join(', ') ?: '—',
                'edit_url' => route('parents.edit', $guardian),
                'delete_url' => route('parents.destroy', $guardian),
            ]
        );

        return view('school.index', [
            'title' => 'Parents et tuteurs',
            'createRoute' => 'parents.create',
            'columns' => [
                'name' => 'Nom',
                'phone' => 'Téléphone',
                'email' => 'Courriel',
                'students' => 'Enfants associés',
            ],
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return $this->form(new Guardian());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $studentIds = $data['student_ids'];
        unset($data['student_ids']);

        DB::transaction(function () use ($data, $studentIds): void {
            $guardian = Guardian::create($data);
            $guardian->students()->sync($studentIds);
        });

        return redirect()->route('parents.index')->with('status', 'Parent ou tuteur ajouté.');
    }

    public function edit(Guardian $parent): View
    {
        return $this->form($parent);
    }

    public function update(Request $request, Guardian $parent): RedirectResponse
    {
        $data = $this->validated($request);
        $studentIds = $data['student_ids'];
        unset($data['student_ids']);

        DB::transaction(function () use ($parent, $data, $studentIds): void {
            $parent->update($data);
            $parent->students()->sync($studentIds);
        });

        return redirect()->route('parents.index')->with('status', 'Parent ou tuteur modifié.');
    }

    public function destroy(Guardian $parent): RedirectResponse
    {
        $parent->delete();

        return redirect()->route('parents.index')->with('status', 'Parent ou tuteur supprimé.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
            'profession' => ['nullable', 'string', 'max:255'],
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['required', 'integer', 'distinct', 'exists:students,id'],
        ]);
    }

    private function form(Guardian $guardian): View
    {
        return view('guardians.form', [
            'guardian' => $guardian,
            'students' => Student::orderBy('name')->get(['id', 'name', 'registration_number']),
            'action' => $guardian->exists ? route('parents.update', $guardian) : route('parents.store'),
            'method' => $guardian->exists ? 'PUT' : 'POST',
            'title' => $guardian->exists ? 'Modifier un parent ou tuteur' : 'Ajouter un parent ou tuteur',
        ]);
    }
}
