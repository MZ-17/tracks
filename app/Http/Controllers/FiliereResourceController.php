<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Models\Filiere;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FiliereResourceController extends Controller
{
    public function index()
    {
        $filieres = Filiere::with('departement')->orderBy('nom_filiere')->get();
        $departements = Departement::orderBy('nom_departement')->get();
        return view('administration/filiere', compact('filieres', 'departements'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'code_filiere' => ['required', 'string', 'max:20', 'unique:filiere,code_filiere'],
            'nom_filiere' => ['required', 'string', 'max:120'],
            'description_filiere' => ['nullable', 'string', 'max:255'],
            'duree_filiere' => ['nullable', 'integer'],
            'id_departement' => ['required', 'integer', 'exists:departement,id_departement'],
        ]);

        $filiere = new Filiere($validatedData);
        $filiere->code_filiere = $validatedData['code_filiere'];
        $filiere->save();

        return redirect()
            ->route('filieres.index')
            ->with('success', 'La filiere a été ajouté avec succès.');
    }

    public function update(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'code_filiere' => ['required', 'string', 'exists:filiere,code_filiere'],
            'nom_filiere' => ['required', 'string', 'max:120'],
            'description_filiere' => ['nullable', 'string', 'max:255'],
            'duree_filiere' => ['nullable', 'integer'],
            'id_departement' => ['required', 'integer', 'exists:departement,id_departement'],
        ]);

        $filiere = Filiere::findOrFail($validatedData['code_filiere']);

        $filiere->update([
            'nom_filiere' => $validatedData['nom_filiere'],
            'description_filiere' => $validatedData['description_filiere'] ?? null,
            'duree_filiere' => $validatedData['duree_filiere'] ?? null,
            'id_departement' => $validatedData['id_departement'],
        ]);

        return redirect()
            ->route('filieres.index')
            ->with('success', 'Le Filiere a été modifié avec succès.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'code_filiere' => ['required', 'string'],
        ]);

        $filiere = Filiere::findOrFail($validatedData['code_filiere']);

        $filiere->delete();

        return redirect()
            ->route('filieres.index')
            ->with('success', 'Le Filiere a été supprimé avec succès.');
    }
}
