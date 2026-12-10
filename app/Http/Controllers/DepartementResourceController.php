<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illumninate\Http\UploadedFile;

class DepartementResourceController extends Controller
{
    public function index()
    {
        $departements = Departement::orderBy('nom_departement')->get();

        return view('administration/departement', compact('departements'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'nom_departement' => ['required', 'string', 'max:120'],
            'sigle_departement' => ['nullable', 'string', 'max:20'],
            'description_departement' => ['nullable', 'string', 'max:255'],
            'logo_departement' => ['nullable', 'string', 'max:255'],
        ]);

        Departement::create($validatedData);

        return redirect()
            ->route('departements.index')
            ->with('success', 'Le département a été ajouté avec succès.');
    }

    public function update(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'id_departement' => ['required', 'integer'],
            'nom_departement' => ['required', 'string', 'max:120'],
            'sigle_departement' => ['nullable', 'string', 'max:20'],
            'description_departement' => ['nullable', 'string', 'max:255'],
            'logo_departement' => ['nullable', 'string', 'max:255'],
        ]);

        $departement = Departement::findOrFail($validatedData['id_departement']);

        $departement->update([
            'nom_departement' => $validatedData['nom_departement'],
            'sigle_departement' => $validatedData['sigle_departement'] ?? null,
            'description_departement' => $validatedData['description_departement'] ?? null,
            'logo_departement' => $validatedData['logo_departement'] ?? null,
        ]);

        return redirect()
            ->route('departements.index')
            ->with('success', 'Le département a été modifié avec succès.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'id_departement' => ['required', 'integer'],
        ]);

        $departement = Departement::findOrFail($validatedData['id_departement']);

        $departement->delete();

        return redirect()
            ->route('departements.index')
            ->with('success', 'Le département a été supprimé avec succès.');
    }

    public function stockerLogo(UpdloadFile $fichier, string $sigle): string{
        $chemin = $this->cheminLogo($sigle, $fichier->extension());
        return $fichier->storeAs(dirname($chemin), basename($chemin), 'public');
    }

    private function regles(?Departement $departement =null): array{
        $sigleObligatoire= $departement?->logo_departement ? 'required' :
        'required_with:logo_departement';

        return [
            'nom_departement' =>['required','string','max:120'],
            'sigle_departement' =>[
                $sigleObligatoire, 'nullable','string','max:20',
                Rule::unique('departement','sigle_departement')
                ->ignore($departement?->id_departement, 'id_departement'),
            ],
            'description_departement' => ['nullable', 'string' ,'max:255'],
            'logo_departement' => ['nullable', 'image' ,'mimes:jpeg,png,jpg,gif,svg,webp' ,'max:2048'],
        ];
    }

    private function cheminLogo(string $sigle, string $extension): string{
        $nom = preg_replace('/[^a-zA-Z0-9]/', '_', trim($sigle));
        return 'logo/' . $nom . '.' . strtolower($extension);
    }
}
