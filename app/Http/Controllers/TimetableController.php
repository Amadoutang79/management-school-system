<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TimetableEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TimetableController extends Controller
{
    public function index(): View
    {
        $rows = TimetableEntry::with(['classroom', 'subject', 'teacher'])
            ->orderBy('day_of_week')
            ->orderBy('starts_at')
            ->paginate(25)
            ->through(fn (TimetableEntry $entry) => [
                'day' => TimetableEntry::DAYS[$entry->day_of_week],
                'time' => substr($entry->starts_at, 0, 5).'–'.substr($entry->ends_at, 0, 5),
                'classroom' => $entry->classroom->name,
                'subject' => $entry->subject->name,
                'teacher' => $entry->teacher->name,
                'room' => $entry->room ?: '—',
                'edit_url' => route('timetables.edit', $entry),
                'delete_url' => route('timetables.destroy', $entry),
            ]);

        return view('school.index', [
            'title' => 'Emplois du temps',
            'createRoute' => 'timetables.create',
            'columns' => [
                'day' => 'Jour',
                'time' => 'Horaire',
                'classroom' => 'Classe',
                'subject' => 'Matière',
                'teacher' => 'Enseignant',
                'room' => 'Salle',
            ],
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return $this->form(new TimetableEntry());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $this->ensureNoConflict($data);
        TimetableEntry::create($data);

        return redirect()->route('timetables.index')->with('status', 'Cours ajouté à l’emploi du temps.');
    }

    public function edit(TimetableEntry $timetable): View
    {
        return $this->form($timetable);
    }

    public function update(Request $request, TimetableEntry $timetable): RedirectResponse
    {
        $data = $this->validated($request);
        $this->ensureNoConflict($data, $timetable);
        $timetable->update($data);

        return redirect()->route('timetables.index')->with('status', 'Emploi du temps modifié.');
    }

    public function destroy(TimetableEntry $timetable): RedirectResponse
    {
        $timetable->delete();

        return redirect()->route('timetables.index')->with('status', 'Cours supprimé de l’emploi du temps.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'teacher_id' => ['required', 'exists:teachers,id'],
            'day_of_week' => ['required', 'integer', 'between:1,7'],
            'starts_at' => ['required', 'date_format:H:i'],
            'ends_at' => ['required', 'date_format:H:i', 'after:starts_at'],
            'room' => ['nullable', 'string', 'max:100'],
        ]);
    }

    private function ensureNoConflict(array $data, ?TimetableEntry $except = null): void
    {
        $overlap = TimetableEntry::where('day_of_week', $data['day_of_week'])
            ->where('starts_at', '<', $data['ends_at'])
            ->where('ends_at', '>', $data['starts_at'])
            ->when($except, fn ($query) => $query->whereKeyNot($except->id));

        $conflicts = [
            'classroom_id' => ['classroom_id', 'La classe a déjà un cours à cet horaire.'],
            'teacher_id' => ['teacher_id', 'L’enseignant a déjà un cours à cet horaire.'],
        ];

        foreach ($conflicts as $field => [$column, $message]) {
            if ((clone $overlap)->where($column, $data[$field])->exists()) {
                throw ValidationException::withMessages([$field => $message]);
            }
        }

        if ($data['room'] !== null && (clone $overlap)->where('room', $data['room'])->exists()) {
            throw ValidationException::withMessages(['room' => 'La salle est déjà réservée à cet horaire.']);
        }
    }

    private function form(TimetableEntry $entry): View
    {
        $editing = $entry->exists;

        return view('school.form', [
            'title' => $editing ? 'Modifier un cours' : 'Ajouter un cours à l’emploi du temps',
            'action' => $editing ? route('timetables.update', $entry) : route('timetables.store'),
            'method' => $editing ? 'PUT' : 'POST',
            'record' => $entry,
            'fields' => [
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
                'teacher_id' => [
                    'label' => 'Enseignant',
                    'type' => 'select',
                    'required' => true,
                    'options' => Teacher::orderBy('name')->pluck('name', 'id')->all(),
                ],
                'day_of_week' => [
                    'label' => 'Jour',
                    'type' => 'select',
                    'required' => true,
                    'options' => TimetableEntry::DAYS,
                ],
                'starts_at' => ['label' => 'Heure de début', 'type' => 'time', 'required' => true],
                'ends_at' => ['label' => 'Heure de fin', 'type' => 'time', 'required' => true],
                'room' => ['label' => 'Salle', 'type' => 'text'],
            ],
        ]);
    }
}
