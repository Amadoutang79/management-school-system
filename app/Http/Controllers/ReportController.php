<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Classroom;
use App\Models\FeePayment;
use App\Models\Expense;
use App\Models\Student;
use App\Models\StaffMember;
use App\Models\Teacher;
use App\Models\SchoolSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'start_date' => ['nullable', 'date', 'required_with:end_date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);
        $startDate = $filters['start_date'] ?? today()->startOfMonth()->toDateString();
        $endDate = $filters['end_date'] ?? today()->toDateString();

        $attendance = AttendanceRecord::whereBetween('date', [$startDate, $endDate])
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $attendanceTotal = (int) $attendance->sum();
        $attendanceRate = $attendanceTotal > 0
            ? round((($attendance['present'] ?? 0) / $attendanceTotal) * 100, 1)
            : null;

        return view('reports.index', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'studentsTotal' => Student::count(),
            'studentsActive' => Student::where('status', 'active')->count(),
            'studentsInactive' => Student::where('status', '!=', 'active')->count(),
            'teachersTotal' => Teacher::count(),
            'staffTotal' => StaffMember::where('status', 'active')->count(),
            'classrooms' => Classroom::withCount('students')->orderBy('name')->get(),
            'attendance' => $attendance,
            'attendanceRate' => $attendanceRate,
            'attendanceTotal' => $attendanceTotal,
            'collected' => FeePayment::whereBetween('paid_at', [$startDate, $endDate])->sum('amount'),
            'expenses' => Expense::whereBetween('spent_at', [$startDate, $endDate])->sum('amount'),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $request->validate([
            'type' => ['required', 'in:students,attendance,payments,expenses'],
            'start_date' => ['nullable', 'date', 'required_with:end_date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);
        $startDate = $filters['start_date'] ?? today()->startOfMonth()->toDateString();
        $endDate = $filters['end_date'] ?? today()->toDateString();
        $type = $filters['type'];

        return response()->streamDownload(function () use ($type, $startDate, $endDate): void {
            $output = fopen('php://output', 'w');
            if ($output === false) {
                throw new \RuntimeException('Impossible d’ouvrir le flux du fichier CSV.');
            }

            fwrite($output, "\xEF\xBB\xBF");

            if ($type === 'students') {
                fputcsv($output, ['Matricule', 'Nom', 'Courriel', 'Téléphone', 'Classe', 'Statut'], ';');
                Student::with('classroom')->orderBy('name')->chunk(200, function ($students) use ($output): void {
                    foreach ($students as $student) {
                        fputcsv($output, [
                            $this->csvCell($student->registration_number),
                            $this->csvCell($student->name),
                            $this->csvCell($student->email),
                            $this->csvCell($student->phone),
                            $this->csvCell($student->classroom?->name),
                            $this->csvCell($student->status),
                        ], ';');
                    }
                });
            } elseif ($type === 'attendance') {
                fputcsv($output, ['Date', 'Élève', 'Classe', 'Statut', 'Justification'], ';');
                AttendanceRecord::with('student.classroom')
                    ->whereBetween('date', [$startDate, $endDate])
                    ->orderBy('date')
                    ->chunk(200, function ($records) use ($output): void {
                        foreach ($records as $record) {
                            fputcsv($output, [
                                $record->date,
                                $this->csvCell($record->student->name),
                                $this->csvCell($record->student->classroom?->name),
                                $this->csvCell($record->status),
                                $this->csvCell($record->justification),
                            ], ';');
                        }
                    });
            } elseif ($type === 'payments') {
                fputcsv($output, ['Date', 'Reçu', 'Élève', 'Frais', 'Montant', 'Moyen', 'Référence'], ';');
                FeePayment::with(['student', 'fee'])
                    ->whereBetween('paid_at', [$startDate, $endDate])
                    ->orderBy('paid_at')
                    ->chunk(200, function ($payments) use ($output): void {
                        foreach ($payments as $payment) {
                            fputcsv($output, [
                                $payment->paid_at->format('Y-m-d'),
                                $this->csvCell($payment->receipt_number),
                                $this->csvCell($payment->student->name),
                                $this->csvCell($payment->fee->name),
                                (string) $payment->amount,
                                $this->csvCell(FeePayment::METHODS[$payment->method] ?? $payment->method),
                                $this->csvCell($payment->reference),
                            ], ';');
                        }
                    });
            } else {
                fputcsv($output, ['Date', 'Catégorie', 'Description', 'Fournisseur', 'Montant', 'Référence'], ';');
                Expense::whereBetween('spent_at', [$startDate, $endDate])
                    ->orderBy('spent_at')
                    ->chunk(200, function ($expenses) use ($output): void {
                        foreach ($expenses as $expense) {
                            fputcsv($output, [
                                $expense->spent_at->format('Y-m-d'),
                                $this->csvCell($expense->category),
                                $this->csvCell($expense->description),
                                $this->csvCell($expense->vendor),
                                (string) $expense->amount,
                                $this->csvCell($expense->reference),
                            ], ';');
                        }
                    });
            }

            fclose($output);
        }, "rapport-{$type}-{$startDate}-{$endDate}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function gradebook(Request $request): View
    {
        $filters = $request->validate([
            'classroom_id' => ['nullable', 'exists:classrooms,id'],
            'start_date' => ['nullable', 'date', 'required_with:end_date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $classroomId = $filters['classroom_id'] ?? null;
        $students = collect();
        $subjects = collect();

        if ($classroomId) {
            $students = Student::where('classroom_id', $classroomId)
                ->where('status', 'active')
                ->with(['grades' => function ($query) use ($filters) {
                    $query->with('subject:id,name,coefficient')
                        ->when($filters['start_date'] ?? null, fn ($query, $date) => $query->whereDate('assessment_date', '>=', $date))
                        ->when($filters['end_date'] ?? null, fn ($query, $date) => $query->whereDate('assessment_date', '<=', $date));
                }])
                ->orderBy('name')
                ->get();

            $rows = $students->map(function (Student $student) {
                $bySubject = $student->grades->groupBy('subject_id')->map(function ($grades) {
                    $subject = $grades->first()->subject;

                    return [
                        'name' => $subject->name,
                        'coefficient' => (float) $subject->coefficient,
                        'average' => (float) $grades->avg(fn ($grade) => (float) $grade->score),
                    ];
                });
                $weightTotal = $bySubject->sum('coefficient');
                $average = $weightTotal > 0
                    ? $bySubject->sum(fn ($subject) => $subject['average'] * $subject['coefficient']) / $weightTotal
                    : null;

                return [
                    'student' => $student,
                    'subjects' => $bySubject->sortBy('name'),
                    'average' => $average === null ? null : round($average, 2),
                    'rank' => null,
                ];
            })->sortBy(fn ($row) => $row['average'] === null ? -1 : $row['average'])->reverse()->values();

            $rank = 0;
            $previousAverage = null;
            $rows = $rows->map(function (array $row, int $index) use (&$rank, &$previousAverage): array {
                if ($row['average'] !== $previousAverage) {
                    $rank = $index + 1;
                    $previousAverage = $row['average'];
                }

                $row['rank'] = $row['average'] === null ? '—' : $rank;

                return $row;
            });

            $subjects = $rows->flatMap(fn ($row) => $row['subjects'])
                ->unique('name')
                ->sortBy('name')
                ->values();
            $students = $rows;
        }

        return view('reports.gradebook', [
            'classrooms' => Classroom::orderBy('name')->pluck('name', 'id'),
            'classroomId' => $classroomId,
            'startDate' => $filters['start_date'] ?? null,
            'endDate' => $filters['end_date'] ?? null,
            'maxScore' => (int) SchoolSetting::value('grading_max'),
            'students' => $students,
            'subjects' => $subjects,
        ]);
    }

    private function csvCell(?string $value): string
    {
        $value = $value ?? '';

        return preg_match('/^[=+\-@]/', $value) === 1 ? "'".$value : $value;
    }
}
