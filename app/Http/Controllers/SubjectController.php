<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(): View
    {
        $rows = Subject::with('teacher')->orderBy('name')->paginate(15)->through(
            fn (Subject $subject) => [
                'name' => $subject->name,
                'coefficient' => number_format((float) $subject->coefficient, 2),
                'teacher' => $subject->teacher?->name ?: '—',
                'edit_url' => route('subjects.edit', $subject),
                'delete_url' => route('subjects.destroy', $subject),
            ]
        );

        return view('school.index', [
            'title' => 'Matières',
            'createRoute' => 'subjects.create',
            'columns' => ['name' => 'Matière', 'coefficient' => 'Coefficient', 'teacher' => 'Enseignant'],
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return $this->form(new Subject());
    }

    public function store(Request $request): RedirectResponse
    {
        Subject::create($this->validated($request));

        return redirect()->route('subjects.index')->with('status', 'Matière ajoutée.');
    }

    public function edit(Subject $subject): View
    {
        return $this->form($subject);
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $subject->update($this->validated($request, $subject));

        return redirect()->route('subjects.index')->with('status', 'Matière modifiée.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->delete();

        return redirect()->route('subjects.index')->with('status', 'Matière supprimée.');
    }

    private function validated(Request $request, ?Subject $subject = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('subjects')->ignore($subject)],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'coefficient' => ['required', 'numeric', 'between:0.1,10'],
        ]);
    }

    private function form(Subject $subject): View
    {
        $editing = $subject->exists;

        return view('school.form', [
            'title' => $editing ? 'Modifier une matière' : 'Ajouter une matière',
            'action' => $editing ? route('subjects.update', $subject) : route('subjects.store'),
            'method' => $editing ? 'PUT' : 'POST',
            'record' => $subject,
            'fields' => [
                'name' => ['label' => 'Nom de la matière', 'type' => 'text', 'required' => true],
                'coefficient' => [
                    'label' => 'Coefficient',
                    'type' => 'number',
                    'required' => true,
                    'attributes' => ['min' => '0.1', 'max' => '10', 'step' => '0.1'],
                ],
                'teacher_id' => [
                    'label' => 'Enseignant',
                    'type' => 'select',
                    'options' => Teacher::orderBy('name')->pluck('name', 'id')->all(),
                ],
            ],
        ]);
    }
}
