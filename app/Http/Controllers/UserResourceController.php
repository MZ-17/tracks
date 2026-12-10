<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserResourceController extends Controller
{
    public function index(): View
    {
        $users = User::with(['departement', 'roles'])->orderBy('name_user')->get();
        $departements = Departement::orderBy('nom_departement')->get();
        $roles = Role::orderBy('libelle')->get();

        return view('administration.user', compact('users', 'departements', 'roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('ajout', array_merge($this->regles(), [
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]));

        $data['password'] = Hash::make($data['password']);
        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        $user = User::create($data);
        $user->roles()->sync($roles);

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    public function show(User $user): View
    {
        $user->load(['departement', 'roles', 'inscriptions']);

        return view('administration.user_show', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validateWithBag('edition', array_merge($this->regles($user), [
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]));

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        $user->update($data);
        $user->roles()->sync($roles);

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->inscriptions()->exists() || $user->seances()->exists()) {
            return redirect()->route('users.index')
                ->with('error', 'Impossible de supprimer : cet utilisateur a des inscriptions ou des séances.');
        }

        $user->roles()->detach();
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }

    private function regles(?User $user = null): array
    {
        return [
            'name_user' => ['required', 'string', 'max:255'],
            'last_name_user' => ['nullable', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id_user, 'id_user'),
            ],
            'matricule' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'matricule')->ignore($user?->id_user, 'id_user'),
            ],
            'phone_number' => ['required', 'string', 'max:30'],
            'date_of_birth' => ['required', 'date'],
            'sexe' => ['required', 'string', 'max:20'],
            'id_departement' => ['nullable', 'integer', 'exists:departement,id_departement'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'exists:role,id_role'],
        ];
    }
}
