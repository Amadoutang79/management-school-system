<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\SchoolSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(): View
    {
        $maxScore = (int) SchoolSetting::value('grading_max');
        $rows = Grade::with(['student', 'subject', 'exam'])->latest('assessment_date')->paginate(15)->through(
            fn (Grade $grade) => [
                'student' => $grade->student->name,
                'subject' => $grade->subject->name,
                'exam' => $grade->exam?->name ?: '—',
                'title' => $grade->title ?: '—',
                'score' => number_format((float) $grade->score, 2).' / '.$maxScore,
                'assessment_date' => $grade->assessment_date?->format('d/m/Y') ?: '—',
                'edit_url' => route('grades.edit', $grade),
                'delete_url' => route('grades.destroy', $grade),
            ]
        );

        return view('school.index', [
            'title' => 'Notes',
            'createRoute' => 'grades.create',
            'columns' => [
                'student' => 'Élève',
                'subject' => 'Matière',
                'exam' => 'Examen',
                'title' => 'Évaluation',
                'score' => 'Note',
                'assessment_date' => 'Date',
            ],
            'maxScore' => $maxScore,
            'rows' => $rows,
        ]);
    }

    public function create(Request $request): View
    {
        return $this->form(new Grade(['exam_id' => $request->query('exam_id')]));
    }

    public function store(Request $request): RedirectResponse
    {
        Grade::create($this->validated($request));

        return redirect()->route('grades.index')->with('status', 'Note ajoutée.');
    }

    public function edit(Grade $grade): View
    {
        return $this->form($grade);
    }

    public function update(Request $request, Grade $grade): RedirectResponse
    {
        $grade->update($this->validated($request));

        return redirect()->route('grades.index')->with('status', 'Note modifiée.');
    }

    public function destroy(Grade $grade): RedirectResponse
    {
        $grade->delete();

        return redirect()->route('grades.index')->with('status', 'Note supprimée.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'exam_id' => ['nullable', 'exists:exams,id'],
            'title' => ['nullable', 'string', 'max:255'],
            'score' => ['required', 'numeric', 'between:0,'.(int) SchoolSetting::value('grading_max')],
            'assessment_date' => ['nullable', 'date'],
        ]);

        if ($data['exam_id'] ?? null) {
            $exam = Exam::findOrFail($data['exam_id']);
            $student = Student::findOrFail($data['student_id']);

            if ($exam->classroom_id !== $student->classroom_id || $exam->subject_id !== (int) $data['subject_id']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'exam_id' => 'Cet examen ne correspond pas à la classe ou à la matière sélectionnée.',
                ]);
            }

            if ($exam->status !== 'scheduled') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'exam_id' => 'Les notes ne peuvent être associées qu’à un examen programmé.',
                ]);
            }
        }

        return $data;
    }

    private function form(Grade $grade): View
    {
        $editing = $grade->exists;
        $maxScore = (int) SchoolSetting::value('grading_max');

        return view('school.form', [
            'title' => $editing ? 'Modifier une note' : 'Ajouter une note',
            'action' => $editing ? route('grades.update', $grade) : route('grades.store'),
            'method' => $editing ? 'PUT' : 'POST',
            'record' => $grade,
            'fields' => [
                'student_id' => [
                    'label' => 'Élève',
                    'type' => 'select',
                    'required' => true,
                    'options' => Student::orderBy('name')->pluck('name', 'id')->all(),
                ],
                'subject_id' => [
                    'label' => 'Matière',
                    'type' => 'select',
                    'required' => true,
                    'options' => Subject::orderBy('name')->pluck('name', 'id')->all(),
                ],
                'exam_id' => [
                    'label' => 'Examen (facultatif)',
                    'type' => 'select',
                    'options' => Exam::where('status', 'scheduled')->orderBy('exam_date')->pluck('name', 'id')->all(),
                ],
                'title' => ['label' => 'Nom de l’évaluation', 'type' => 'text'],
                'score' => [
                    'label' => 'Note sur '.$maxScore,
                    'type' => 'number',
                    'required' => true,
                    'attributes' => ['min' => '0', 'max' => (string) $maxScore, 'step' => '0.01'],
                ],
                'assessment_date' => ['label' => 'Date', 'type' => 'date'],
            ],
        ]);
    }
}
