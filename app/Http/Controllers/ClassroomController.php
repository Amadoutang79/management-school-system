<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassroomController extends Controller
{
    public function index(): View
    {
        $rows = Classroom::withCount('students')->orderBy('name')->paginate(15)->through(
            fn (Classroom $classroom) => [
                'name' => $classroom->name,
                'level' => $classroom->level ?: '—',
                'school_year' => $classroom->school_year ?: '—',
                'students' => $classroom->students_count,
                'edit_url' => route('classrooms.edit', $classroom),
                'delete_url' => route('classrooms.destroy', $classroom),
            ]
        );

        return view('school.index', [
            'title' => 'Classes',
            'createRoute' => 'classrooms.create',
            'columns' => ['name' => 'Nom', 'level' => 'Niveau', 'school_year' => 'Année scolaire', 'students' => 'Élèves'],
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return $this->form(new Classroom());
    }

    public function store(Request $request): RedirectResponse
    {
        Classroom::create($this->validated($request));

        return redirect()->route('classrooms.index')->with('status', 'Classe ajoutée.');
    }

    public function edit(Classroom $classroom): View
    {
        return $this->form($classroom);
    }

    public function update(Request $request, Classroom $classroom): RedirectResponse
    {
        $classroom->update($this->validated($request));

        return redirect()->route('classrooms.index')->with('status', 'Classe modifiée.');
    }

    public function destroy(Classroom $classroom): RedirectResponse
    {
        $classroom->delete();

        return redirect()->route('classrooms.index')->with('status', 'Classe supprimée.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'level' => ['nullable', 'string', 'max:100'],
            'school_year' => ['nullable', 'string', 'max:20'],
        ]);
    }

    private function form(Classroom $classroom): View
    {
        $editing = $classroom->exists;
        $route = $editing ? route('classrooms.update', $classroom) : route('classrooms.store');

        return view('school.form', [
            'title' => $editing ? 'Modifier une classe' : 'Ajouter une classe',
            'action' => $route,
            'method' => $editing ? 'PUT' : 'POST',
            'record' => $classroom,
            'fields' => [
                'name' => ['label' => 'Nom de la classe', 'type' => 'text', 'required' => true],
                'level' => ['label' => 'Niveau', 'type' => 'text'],
                'school_year' => ['label' => 'Année scolaire', 'type' => 'text'],
            ],
        ]);
    }
}
