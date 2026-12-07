<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function index(): View
    {
        $rows = Teacher::orderBy('name')->paginate(15)->through(
            fn (Teacher $teacher) => [
                'name' => $teacher->name,
                'email' => $teacher->email ?: '—',
                'phone' => $teacher->phone ?: '—',
                'edit_url' => route('teachers.edit', $teacher),
                'delete_url' => route('teachers.destroy', $teacher),
            ]
        );

        return view('school.index', [
            'title' => 'Enseignants',
            'createRoute' => 'teachers.create',
            'columns' => ['name' => 'Nom', 'email' => 'Courriel', 'phone' => 'Téléphone'],
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return $this->form(new Teacher(), 'teachers.store', 'POST');
    }

    public function store(Request $request): RedirectResponse
    {
        Teacher::create($this->validated($request));

        return redirect()->route('teachers.index')->with('status', 'Enseignant ajouté.');
    }

    public function edit(Teacher $teacher): View
    {
        return $this->form($teacher, 'teachers.update', 'PUT');
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        $teacher->update($this->validated($request, $teacher));

        return redirect()->route('teachers.index')->with('status', 'Enseignant modifié.');
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        $teacher->delete();

        return redirect()->route('teachers.index')->with('status', 'Enseignant supprimé.');
    }

    private function validated(Request $request, ?Teacher $teacher = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('teachers')->ignore($teacher)],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);
    }

    private function form(Teacher $teacher, string $route, string $method): View
    {
        return view('school.form', [
            'title' => $teacher->exists ? 'Modifier un enseignant' : 'Ajouter un enseignant',
            'action' => $teacher->exists ? route($route, $teacher) : route($route),
            'method' => $method,
            'record' => $teacher,
            'fields' => [
                'name' => ['label' => 'Nom complet', 'type' => 'text', 'required' => true],
                'email' => ['label' => 'Courriel', 'type' => 'email'],
                'phone' => ['label' => 'Téléphone', 'type' => 'text'],
            ],
        ]);
    }
}
