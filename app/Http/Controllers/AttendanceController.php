<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'date' => ['nullable', 'date'],
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
        ]);
        $date = $filters['date'] ?? today()->toDateString();
        $classroomId = $filters['classroom_id'] ?? null;

        $query = AttendanceRecord::with(['student.classroom'])
            ->whereDate('date', $date)
            ->when($classroomId, fn ($query) => $query->whereHas(
                'student',
                fn ($students) => $students->where('classroom_id', $classroomId)
            ));

        $summary = (clone $query)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $records = $query->orderBy('status')
            ->orderBy('student_id')
            ->paginate(25)
            ->withQueryString();

        return view('attendance.index', [
            'records' => $records,
            'classrooms' => Classroom::orderBy('name')->pluck('name', 'id'),
            'date' => $date,
            'classroomId' => $classroomId,
            'summary' => $summary,
            'statuses' => AttendanceRecord::STATUSES,
        ]);
    }

    public function create(Request $request): View
    {
        $filters = $request->validate([
            'date' => ['nullable', 'date'],
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
        ]);
        $date = $filters['date'] ?? today()->toDateString();
        $classroomId = $filters['classroom_id'] ?? null;
        $students = collect();

        if ($classroomId) {
            $students = Student::where('classroom_id', $classroomId)
                ->with(['attendanceRecords' => fn ($query) => $query->whereDate('date', $date)])
                ->orderBy('name')
                ->get();
        }

        return view('attendance.create', [
            'classrooms' => Classroom::orderBy('name')->pluck('name', 'id'),
            'classroomId' => $classroomId,
            'date' => $date,
            'students' => $students,
            'statuses' => AttendanceRecord::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'date' => ['required', 'date'],
            'records' => ['required', 'array', 'min:1'],
            'records.*.status' => ['required', 'in:'.implode(',', array_keys(AttendanceRecord::STATUSES))],
            'records.*.justification' => ['nullable', 'string', 'max:1000'],
        ]);

        $studentIds = Student::where('classroom_id', $data['classroom_id'])
            ->orderBy('id')
            ->pluck('id')
            ->all();
        $submittedIds = array_map('intval', array_keys($data['records']));

        if (array_diff($studentIds, $submittedIds) || array_diff($submittedIds, $studentIds)) {
            throw ValidationException::withMessages([
                'records' => 'La liste des élèves a changé. Rechargez l’appel avant de l’enregistrer.',
            ]);
        }

        DB::transaction(function () use ($data, $studentIds): void {
            foreach ($studentIds as $studentId) {
                AttendanceRecord::updateOrCreate(
                    ['student_id' => $studentId, 'date' => $data['date']],
                    [
                        'status' => $data['records'][$studentId]['status'],
                        'justification' => $data['records'][$studentId]['justification'] ?? null,
                    ]
                );
            }
        });

        return redirect()->route('attendances.index', [
            'date' => $data['date'],
            'classroom_id' => $data['classroom_id'],
        ])->with('status', 'Appel enregistré.');
    }
}
