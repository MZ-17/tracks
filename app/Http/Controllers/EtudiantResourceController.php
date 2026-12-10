<?php

namespace App\Http\Controllers;

use App\Models\AnneeAcademique;
use App\Models\Classe;
use App\Models\Departement;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EtudiantResourceController extends Controller
{
    private const ROLE = 'etudiant';

    public function index()
    {
        $type = 'etudiants';
        $config = ['titre' => 'étudiants', 'singulier' => 'étudiant'];

        $users = User::with(['departement', 'inscriptions.classe', 'inscriptions.annee_academique'])
            ->whereHas('roles', fn ($q) => $q->where('libelle', self::ROLE))
            ->orderBy('name_user')
            ->get();

        $departements = Departement::orderBy('nom_departement')->get();
        $classes = Classe::orderBy('code_classe')->get();
        $annees = AnneeAcademique::orderByDesc('date_debut_annee_academique')->get();

        return view('utilisateurs.index', compact('type', 'config', 'users', 'departements', 'classes', 'annees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name_user' => $data['name_user'],
                'last_name_user' => $data['last_name_user'] ?? null,
                'email' => $data['email'],
                'matricule' => !empty($data['matricule']) ? $data['matricule'] : $this->genererMatricule(),
                'phone_number' => $data['phone_number'],
                'date_of_birth' => $data['date_of_birth'],
                'sexe' => $data['sexe'],
                'password' => Hash::make($data['password']),
                'id_departement' => $data['id_departement'] ?? null,
            ]);

            $role = Role::where('libelle', self::ROLE)->firstOrFail();
            $user->roles()->attach($role->id_role);

            $this->enregistrerInscription($user, $data);
        });

        return redirect()
            ->route('etudiants.index')
            ->with('success', "L'étudiant a été ajouté avec succès.");
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate(
            ['id_user' => ['required', 'integer', 'exists:users,id_user']]
            + $this->rules($request->input('id_user'))
        );

        $user = $this->trouver($data['id_user']);

        $champs = [
            'name_user' => $data['name_user'],
            'last_name_user' => $data['last_name_user'] ?? null,
            'email' => $data['email'],
            'phone_number' => $data['phone_number'],
            'date_of_birth' => $data['date_of_birth'],
            'sexe' => $data['sexe'],
            'id_departement' => $data['id_departement'] ?? null,
        ];

        if (!empty($data['matricule'])) {
            $champs['matricule'] = $data['matricule'];
        }
        if (!empty($data['password'])) {
            $champs['password'] = Hash::make($data['password']);
        }

        DB::transaction(function () use ($user, $champs, $data) {
            $user->update($champs);
            $this->enregistrerInscription($user, $data);
        });

        return redirect()
            ->route('etudiants.index')
            ->with('success', "L'étudiant a été modifié avec succès.");
    }

    public function destroy(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'id_user' => ['required', 'integer'],
        ]);

        $this->trouver($validatedData['id_user'])->delete();

        return redirect()
            ->route('etudiants.index')
            ->with('success', "L'étudiant a été supprimé avec succès.");
    }

    private function trouver(int $id): User
    {
        return User::whereHas('roles', fn ($q) => $q->where('libelle', self::ROLE))
            ->findOrFail($id);
    }

    private function rules($id = null): array
    {
        return [
            'name_user' => ['required', 'string', 'max:255'],
            'last_name_user' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id, 'id_user')],
            'matricule' => ['nullable', 'string', 'max:255', Rule::unique('users', 'matricule')->ignore($id, 'id_user')],
            'phone_number' => ['required', 'string', 'max:30'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'sexe' => ['required', Rule::in(['M', 'F'])],
            'password' => [$id !== null ? 'nullable' : 'required', 'string', 'min:8'],
            'id_departement' => ['nullable', 'exists:departement,id_departement'],
            'code_classe' => ['required', 'exists:classe,code_classe'],
            'id_annee' => ['required', 'exists:annee_academique,id_annee'],
        ];
    }

    private function enregistrerInscription(User $user, array $data): void
    {
        DB::table('inscription')
            ->where('id_user', $user->id_user)
            ->where('id_annee', $data['id_annee'])
            ->delete();

        DB::table('inscription')->insert([
            'date_inscription' => now()->toDateString(),
            'statut_inscription' => 'en cours',
            'id_user' => $user->id_user,
            'code_classe' => $data['code_classe'],
            'id_annee' => $data['id_annee'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function genererMatricule(): string
    {
        do {
            $matricule = 'ETU' . date('y') . random_int(10000, 99999);
        } while (User::where('matricule', $matricule)->exists());

        return $matricule;
    }
}
