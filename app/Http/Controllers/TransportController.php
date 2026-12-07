<?php

namespace App\Http\Controllers;

use App\Models\SchoolYear;
use App\Models\Student;
use App\Models\TransportAssignment;
use App\Models\TransportRoute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransportController extends Controller
{
    public function index(): View
    {
        return view('transport.index', [
            'routes' => TransportRoute::withCount(['assignments as active_assignments' => fn ($query) => $query->where('status', 'active')])
                ->with('schoolYear')
                ->orderBy('name')
                ->paginate(15),
            'assignments' => TransportAssignment::with(['route', 'student', 'schoolYear'])
                ->where('status', 'active')
                ->latest()
                ->paginate(20, ['*'], 'assignments_page'),
        ]);
    }

    public function createRoute(): View
    {
        return view('transport.route-form', [
            'schoolYears' => SchoolYear::orderByDesc('starts_on')->pluck('name', 'id'),
        ]);
    }

    public function storeRoute(Request $request): RedirectResponse
    {
        TransportRoute::create($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'stops' => ['required', 'string', 'max:3000'],
            'driver_name' => ['nullable', 'string', 'max:255'],
            'vehicle_registration' => ['nullable', 'string', 'max:50'],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'monthly_fee' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'school_year_id' => ['nullable', 'exists:school_years,id'],
        ]));

        return redirect()->route('transport.index')->with('status', 'Circuit de transport créé.');
    }

    public function createAssignment(): View
    {
        return view('transport.assignment-form', [
            'routes' => TransportRoute::where('status', 'active')
                ->withCount(['assignments as active_assignments' => fn ($query) => $query->where('status', 'active')])
                ->orderBy('name')
                ->get(),
            'students' => Student::where('status', 'active')->orderBy('name')->get(),
            'schoolYears' => SchoolYear::orderByDesc('starts_on')->pluck('name', 'id'),
        ]);
    }

    public function storeAssignment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'transport_route_id' => ['required', 'exists:transport_routes,id'],
            'student_id' => ['required', 'exists:students,id'],
            'school_year_id' => ['nullable', 'exists:school_years,id'],
            'pickup_stop' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data): void {
            $route = TransportRoute::whereKey($data['transport_route_id'])->lockForUpdate()->firstOrFail();

            if ($route->status !== 'active') {
                throw ValidationException::withMessages(['transport_route_id' => 'Ce circuit n’est pas actif.']);
            }

            if ($route->school_year_id !== null && (int) $data['school_year_id'] !== $route->school_year_id) {
                throw ValidationException::withMessages(['school_year_id' => 'L’affectation doit correspondre à l’année scolaire du circuit.']);
            }

            if ($route->assignments()->where('status', 'active')->count() >= $route->capacity) {
                throw ValidationException::withMessages(['transport_route_id' => 'La capacité de ce véhicule est atteinte.']);
            }

            $existingAssignment = TransportAssignment::where('student_id', $data['student_id'])
                ->where('status', 'active')
                ->when(
                    $data['school_year_id'] ?? null,
                    fn ($query, $schoolYearId) => $query->where('school_year_id', $schoolYearId),
                    fn ($query) => $query->whereNull('school_year_id')
                )
                ->exists();

            if ($existingAssignment) {
                throw ValidationException::withMessages(['student_id' => 'Cet élève a déjà une affectation de transport pour cette année.']);
            }

            TransportAssignment::create($data);
        });

        return redirect()->route('transport.index')->with('status', 'Élève affecté au circuit.');
    }
}
