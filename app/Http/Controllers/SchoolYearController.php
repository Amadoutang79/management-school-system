<?php

namespace App\Http\Controllers;

use App\Models\SchoolYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SchoolYearController extends Controller
{
    public function index(): View
    {
        $rows = SchoolYear::orderByDesc('starts_on')->paginate(15)->through(
            fn (SchoolYear $schoolYear) => [
                'name' => $schoolYear->name,
                'starts_on' => $schoolYear->starts_on->format('d/m/Y'),
                'ends_on' => $schoolYear->ends_on->format('d/m/Y'),
                'status' => $schoolYear->status === 'open' ? 'Ouverte' : 'Clôturée',
                'current' => $schoolYear->is_current ? 'Année en cours' : '—',
                'edit_url' => route('school-years.edit', $schoolYear),
                'delete_url' => route('school-years.destroy', $schoolYear),
            ]
        );

        return view('school.index', [
            'title' => 'Années scolaires',
            'createRoute' => 'school-years.create',
            'columns' => [
                'name' => 'Année',
                'starts_on' => 'Début',
                'ends_on' => 'Fin',
                'status' => 'Statut',
                'current' => 'Sélection',
            ],
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return $this->form(new SchoolYear());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data): void {
            if ($data['is_current']) {
                SchoolYear::where('is_current', true)->update(['is_current' => false]);
            }

            SchoolYear::create($data);
        });

        return redirect()->route('school-years.index')->with('status', 'Année scolaire ajoutée.');
    }

    public function edit(SchoolYear $schoolYear): View
    {
        return $this->form($schoolYear);
    }

    public function update(Request $request, SchoolYear $schoolYear): RedirectResponse
    {
        $data = $this->validated($request, $schoolYear);

        DB::transaction(function () use ($data, $schoolYear): void {
            if ($data['is_current']) {
                SchoolYear::where('is_current', true)
                    ->whereKeyNot($schoolYear->id)
                    ->update(['is_current' => false]);
            }

            $schoolYear->update($data);
        });

        return redirect()->route('school-years.index')->with('status', 'Année scolaire modifiée.');
    }

    public function destroy(SchoolYear $schoolYear): RedirectResponse
    {
        if ($schoolYear->is_current) {
            return redirect()->route('school-years.index')
                ->withErrors(['school_year' => 'Clôturez ou désélectionnez l’année en cours avant de la supprimer.']);
        }

        $schoolYear->delete();

        return redirect()->route('school-years.index')->with('status', 'Année scolaire supprimée.');
    }

    private function validated(Request $request, ?SchoolYear $schoolYear = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:20', Rule::unique('school_years')->ignore($schoolYear)],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after:starts_on'],
            'status' => ['required', 'in:open,closed'],
            'is_current' => ['required', 'boolean'],
        ]);

        if ($data['status'] === 'closed' && (bool) $data['is_current']) {
            throw ValidationException::withMessages([
                'is_current' => 'Une année clôturée ne peut pas être sélectionnée comme année en cours.',
            ]);
        }

        return $data;
    }

    private function form(SchoolYear $schoolYear): View
    {
        $editing = $schoolYear->exists;

        return view('school.form', [
            'title' => $editing ? 'Modifier une année scolaire' : 'Ajouter une année scolaire',
            'action' => $editing ? route('school-years.update', $schoolYear) : route('school-years.store'),
            'method' => $editing ? 'PUT' : 'POST',
            'record' => $schoolYear,
            'fields' => [
                'name' => ['label' => 'Nom (ex. 2026-2027)', 'type' => 'text', 'required' => true],
                'starts_on' => ['label' => 'Date de début', 'type' => 'date', 'required' => true],
                'ends_on' => ['label' => 'Date de fin', 'type' => 'date', 'required' => true],
                'status' => [
                    'label' => 'Statut',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['open' => 'Ouverte', 'closed' => 'Clôturée'],
                ],
                'is_current' => [
                    'label' => 'Année en cours',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['1' => 'Oui', '0' => 'Non'],
                ],
            ],
        ]);
    }
}
