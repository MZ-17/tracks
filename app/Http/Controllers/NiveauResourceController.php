<?php

namespace App\Http\Controllers;

use App\Models\Niveau;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NiveauResourceController extends Controller
{public function index()
    {
        $niveaux = niveau::orderBy('libelle_niveau')->get();
        return view('administration/niveau', compact('niveaux'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'libelle_niveau' => ['required', 'string', 'max:120'],
        ]);

        niveau::create($validatedData);

        return redirect()
            ->route('niveaux.index')
            ->with('success', 'Le département a été ajouté avec succès.');
    }

    public function update(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'id_niveau' => ['required', 'integer'],
            'libelle_niveau' => ['required', 'string', 'max:120']
        ]);

        $niveau = niveau::findOrFail($validatedData['id_niveau']);

        $niveau->update([
            'libelle_niveau' => $validatedData['libelle_niveau'],
        ]);

        return redirect()
            ->route('niveaux.index')
            ->with('success', 'Le département a été modifié avec succès.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'id_niveau' => ['required', 'integer'],
        ]);

        $niveau = niveau::findOrFail($validatedData['id_niveau']);

        $niveau->delete();

        return redirect()
            ->route('niveaux.index')
            ->with('success', 'Le département a été supprimé avec succès.');
    }

    private function regles(?niveau $niveau =null): array{
        return [
            'libelle_niveau' =>['required','string','max:120']
        ];
    }
}
