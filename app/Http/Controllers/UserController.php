<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $rows = User::orderBy('name')->paginate(15)->through(
            fn (User $user) => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => config("school_access.roles.{$user->role}", $user->role),
                'edit_url' => route('users.edit', $user),
                'delete_url' => route('users.destroy', $user),
            ]
        );

        return view('school.index', [
            'title' => 'Utilisateurs et permissions',
            'createRoute' => 'users.create',
            'columns' => [
                'name' => 'Nom',
                'email' => 'Adresse e-mail',
                'role' => 'Rôle',
            ],
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return $this->form(new User());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('users.index')->with('status', 'Utilisateur ajouté.');
    }

    public function edit(User $user): View
    {
        return $this->form($user);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        if ($user->role === 'administrator' && $data['role'] !== 'administrator') {
            $this->ensureAnotherAdministratorExists($user);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('status', 'Utilisateur modifié.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return redirect()->route('users.index')
                ->withErrors(['user' => 'Vous ne pouvez pas supprimer votre propre compte ici.']);
        }

        if ($user->role === 'administrator') {
            $this->ensureAnotherAdministratorExists($user);
        }

        $user->delete();

        return redirect()->route('users.index')->with('status', 'Utilisateur supprimé.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'role' => ['required', Rule::in(array_keys(config('school_access.roles')))],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    private function ensureAnotherAdministratorExists(User $user): void
    {
        if (User::where('role', 'administrator')->whereKeyNot($user->id)->doesntExist()) {
            throw ValidationException::withMessages([
                'role' => 'Il doit rester au moins un administrateur actif.',
            ]);
        }
    }

    private function form(User $user): View
    {
        $editing = $user->exists;

        return view('school.form', [
            'title' => $editing ? 'Modifier un utilisateur' : 'Ajouter un utilisateur',
            'action' => $editing ? route('users.update', $user) : route('users.store'),
            'method' => $editing ? 'PUT' : 'POST',
            'record' => $user,
            'fields' => [
                'name' => ['label' => 'Nom complet', 'type' => 'text', 'required' => true],
                'email' => ['label' => 'Adresse e-mail', 'type' => 'email', 'required' => true],
                'role' => [
                    'label' => 'Rôle et permissions associées',
                    'type' => 'select',
                    'required' => true,
                    'options' => config('school_access.roles'),
                ],
                'password' => ['label' => $editing ? 'Nouveau mot de passe (facultatif)' : 'Mot de passe', 'type' => 'password', 'required' => ! $editing],
                'password_confirmation' => ['label' => 'Confirmer le mot de passe', 'type' => 'password', 'required' => ! $editing],
            ],
        ]);
    }
}
