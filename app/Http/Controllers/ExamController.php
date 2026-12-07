<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Exam;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function index(): View
    {
        return view('exams.index', [
            'exams' => Exam::with(['classroom', 'subject'])
                ->withCount('grades')
                ->orderByDesc('exam_date')
                ->paginate(20),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Exam());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $this->ensureNoConflict($data);
        Exam::create($data);

        return redirect()->route('exams.index')->with('status', 'Examen programmé.');
    }

    public function edit(Exam $exam): View
    {
        $this->ensureScheduled($exam);

        return $this->form($exam);
    }

    public function update(Request $request, Exam $exam): RedirectResponse
    {
        $this->ensureScheduled($exam);
        $data = $this->validated($request);
        $this->ensureNoConflict($data, $exam);
        $exam->update($data);

        return redirect()->route('exams.index')->with('status', 'Examen modifié.');
    }

    public function destroy(Exam $exam): RedirectResponse
    {
        if ($exam->status === 'published') {
            throw ValidationException::withMessages([
                'exam' => 'Un examen publié ne peut pas être supprimé.',
            ]);
        }

        $exam->delete();

        return redirect()->route('exams.index')->with('status', 'Examen supprimé.');
    }

    public function publish(Exam $exam): RedirectResponse
    {
        $this->ensureScheduled($exam);

        if ($exam->grades()->doesntExist()) {
            throw ValidationException::withMessages([
                'exam' => 'Saisissez au moins une note avant de publier les résultats.',
            ]);
        }

        $exam->update(['status' => 'published']);

        return redirect()->route('exams.index')->with('status', 'Résultats de l’examen publiés.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'session' => ['required', 'string', 'max:100'],
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'exam_date' => ['required', 'date'],
            'starts_at' => ['required', 'date_format:H:i'],
            'ends_at' => ['required', 'date_format:H:i', 'after:starts_at'],
            'room' => ['nullable', 'string', 'max:100'],
        ]);
    }

    private function ensureNoConflict(array $data, ?Exam $except = null): void
    {
        $overlap = Exam::whereDate('exam_date', $data['exam_date'])
            ->where('status', '!=', 'cancelled')
            ->where('starts_at', '<', $data['ends_at'])
            ->where('ends_at', '>', $data['starts_at'])
            ->when($except, fn ($query) => $query->whereKeyNot($except->id));

        if ((clone $overlap)->where('classroom_id', $data['classroom_id'])->exists()) {
            throw ValidationException::withMessages(['classroom_id' => 'Cette classe a déjà une épreuve à cet horaire.']);
        }

        if ($data['room'] !== null && (clone $overlap)->where('room', $data['room'])->exists()) {
            throw ValidationException::withMessages(['room' => 'Cette salle est déjà réservée à cet horaire.']);
        }
    }

    private function ensureScheduled(Exam $exam): void
    {
        if ($exam->status !== 'scheduled') {
            throw ValidationException::withMessages(['exam' => 'Seul un examen programmé peut être modifié ou publié.']);
        }
    }

    private function form(Exam $exam): View
    {
        $editing = $exam->exists;

        return view('school.form', [
            'title' => $editing ? 'Modifier un examen' : 'Programmer un examen',
            'action' => $editing ? route('exams.update', $exam) : route('exams.store'),
            'method' => $editing ? 'PUT' : 'POST',
            'record' => $exam,
            'fields' => [
                'name' => ['label' => 'Nom de l’épreuve', 'type' => 'text', 'required' => true],
                'session' => ['label' => 'Session', 'type' => 'text', 'required' => true],
                'classroom_id' => [
                    'label' => 'Classe',
                    'type' => 'select',
                    'required' => true,
                    'options' => Classroom::orderBy('name')->pluck('name', 'id')->all(),
                ],
                'subject_id' => [
                    'label' => 'Matière',
                    'type' => 'select',
                    'required' => true,
                    'options' => Subject::orderBy('name')->pluck('name', 'id')->all(),
                ],
                'exam_date' => ['label' => 'Date', 'type' => 'date', 'required' => true],
                'starts_at' => ['label' => 'Heure de début', 'type' => 'time', 'required' => true],
                'ends_at' => ['label' => 'Heure de fin', 'type' => 'time', 'required' => true],
                'room' => ['label' => 'Salle', 'type' => 'text'],
            ],
        ]);
    }
}
