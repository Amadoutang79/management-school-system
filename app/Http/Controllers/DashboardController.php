<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\AttendanceRecord;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'studentsCount' => Student::count(),
            'teachersCount' => Teacher::count(),
            'classroomsCount' => Classroom::count(),
            'subjectsCount' => Subject::count(),
            'gradesCount' => Grade::count(),
            'absencesTodayCount' => AttendanceRecord::whereDate('date', today()->toDateString())
                ->where('status', 'absent')
                ->count(),
        ]);
    }
}
