<?php

namespace App\Http\Controllers;


use App\Models\Classe;
use App\Models\Niveau;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClasseResourceController extends Controller
{
    public function index()
    {
        $classes = Classe::with('niveau')->get();
        $niveaux = Niveau::orderBy('libelle_niveau')->get();
        return view('administration/classe', compact('classes', 'niveaux'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'code_classe' => ['required', 'string', 'max:255', 'unique:classe,code_classe'],
            'nb_etudiant' => ['required', 'integer', 'min:0'],
            'id_niveau' => ['required', 'integer', 'exists:niveau,id_niveau'],
        ]);

        $classe = new Classe($validatedData);
        $classe->code_classe = $validatedData['code_classe'];
        $classe->save();

        return redirect()
            ->route('classes.index')
            ->with('success', 'La classe a été ajouté avec succès.');
    }

    public function update(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'code_classe' => ['required', 'string', 'exists:classe,code_classe'],
            'nb_etudiant' => ['required', 'integer', 'min:0'],
            'id_niveau' => ['required', 'integer', 'exists:niveau,id_niveau'],
        ]);

        $classe = Classe::findOrFail($validatedData['code_classe']);

        $classe->update([
            'nb_etudiant' => $validatedData['nb_etudiant'],
            'id_niveau' => $validatedData['id_niveau'],
        ]);

        return redirect()
            ->route('classes.index')
            ->with('success', 'Le classe a été modifié avec succès.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'code_classe' => ['required', 'string'],
        ]);

        $classe = Classe::findOrFail($validatedData['code_classe']);

        $classe->delete();

        return redirect()
            ->route('classes.index')
            ->with('success', 'Le classe a été supprimé avec succès.');
    }
}
