<?php

namespace App\Http\Controllers;

use App\Models\StaffMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffMemberController extends Controller
{
    public function index(): View
    {
        $rows = StaffMember::orderBy('name')->paginate(15)->through(fn (StaffMember $staff) => [
            'name' => $staff->name,
            'position' => $staff->position,
            'department' => $staff->department ?: '—',
            'phone' => $staff->phone ?: '—',
            'status' => ['active' => 'Actif', 'on_leave' => 'En congé', 'inactive' => 'Inactif'][$staff->status],
            'edit_url' => route('staff.edit', $staff),
            'delete_url' => route('staff.destroy', $staff),
        ]);

        return view('school.index', [
            'title' => 'Personnel administratif',
            'createRoute' => 'staff.create',
            'columns' => ['name' => 'Nom', 'position' => 'Fonction', 'department' => 'Service', 'phone' => 'Téléphone', 'status' => 'Statut'],
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return $this->form(new StaffMember());
    }

    public function store(Request $request): RedirectResponse
    {
        StaffMember::create($this->validated($request));

        return redirect()->route('staff.index')->with('status', 'Membre du personnel ajouté.');
    }

    public function edit(StaffMember $staff): View
    {
        return $this->form($staff);
    }

    public function update(Request $request, StaffMember $staff): RedirectResponse
    {
        $staff->update($this->validated($request, $staff));

        return redirect()->route('staff.index')->with('status', 'Membre du personnel modifié.');
    }

    public function destroy(StaffMember $staff): RedirectResponse
    {
        $staff->delete();

        return redirect()->route('staff.index')->with('status', 'Membre du personnel supprimé.');
    }

    private function validated(Request $request, ?StaffMember $staff = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('staff_members')->ignore($staff)],
            'phone' => ['nullable', 'string', 'max:30'],
            'contract_type' => ['nullable', 'string', 'max:100'],
            'salary' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'hired_on' => ['nullable', 'date'],
            'status' => ['required', 'in:active,on_leave,inactive'],
        ]);
    }

    private function form(StaffMember $staff): View
    {
        $editing = $staff->exists;

        return view('school.form', [
            'title' => $editing ? 'Modifier un membre du personnel' : 'Ajouter un membre du personnel',
            'action' => $editing ? route('staff.update', $staff) : route('staff.store'),
            'method' => $editing ? 'PUT' : 'POST',
            'record' => $staff,
            'fields' => [
                'name' => ['label' => 'Nom complet', 'type' => 'text', 'required' => true],
                'position' => ['label' => 'Fonction', 'type' => 'text', 'required' => true],
                'department' => ['label' => 'Service', 'type' => 'text'],
                'email' => ['label' => 'Courriel', 'type' => 'email'],
                'phone' => ['label' => 'Téléphone', 'type' => 'text'],
                'contract_type' => ['label' => 'Type de contrat', 'type' => 'text'],
                'salary' => ['label' => 'Salaire', 'type' => 'number', 'attributes' => ['min' => '0', 'step' => '0.01']],
                'hired_on' => ['label' => 'Date de recrutement', 'type' => 'date'],
                'status' => [
                    'label' => 'Statut',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['active' => 'Actif', 'on_leave' => 'En congé', 'inactive' => 'Inactif'],
                ],
            ],
        ]);
    }
}
