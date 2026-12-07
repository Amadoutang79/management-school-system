<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\CurriculumUnit;
use App\Models\SchoolYear;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CurriculumController extends Controller
{
    public function index(): View
    {
        $units = CurriculumUnit::with(['classroom', 'subject', 'schoolYear'])
            ->orderBy('school_year_id')
            ->orderBy('classroom_id')
            ->orderBy('subject_id')
            ->orderBy('sequence')
            ->paginate(20);

        return view('curriculum.index', compact('units'));
    }

    public function create(): View
    {
        return $this->form(new CurriculumUnit());
    }

    public function store(Request $request): RedirectResponse
    {
        CurriculumUnit::create([
            ...$this->validated($request),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('curriculum.index')->with('status', 'Séquence de programme ajoutée.');
    }

    public function edit(CurriculumUnit $curriculum): View
    {
        return $this->form($curriculum);
    }

    public function update(Request $request, CurriculumUnit $curriculum): RedirectResponse
    {
        $curriculum->update($this->validated($request));

        return redirect()->route('curriculum.index')->with('status', 'Séquence de programme modifiée.');
    }

    public function destroy(CurriculumUnit $curriculum): RedirectResponse
    {
        $curriculum->delete();

        return redirect()->route('curriculum.index')->with('status', 'Séquence de programme supprimée.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'school_year_id' => ['required', 'exists:school_years,id'],
            'title' => ['required', 'string', 'max:255'],
            'period' => ['required', 'string', 'max:100'],
            'sequence' => ['required', 'integer', 'min:1', 'max:1000'],
            'hours' => ['nullable', 'numeric', 'gt:0', 'max:999.99'],
            'learning_objectives' => ['required', 'string', 'max:5000'],
            'content' => ['required', 'string', 'max:20000'],
            'assessment_methods' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);
    }

    private function form(CurriculumUnit $unit): View
    {
        return view('curriculum.form', [
            'unit' => $unit,
            'title' => $unit->exists ? 'Modifier le programme' : 'Ajouter une séquence au programme',
            'action' => $unit->exists ? route('curriculum.update', $unit) : route('curriculum.store'),
            'method' => $unit->exists ? 'PUT' : 'POST',
            'classrooms' => Classroom::orderBy('name')->pluck('name', 'id'),
            'subjects' => Subject::orderBy('name')->pluck('name', 'id'),
            'schoolYears' => SchoolYear::orderByDesc('starts_on')->pluck('name', 'id'),
        ]);
    }
}
