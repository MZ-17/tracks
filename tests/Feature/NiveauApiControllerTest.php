<?php

use App\Models\Departement;
use App\Models\Filiere;
use App\Models\Niveau;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('patching a niveau without filieres keeps its existing filieres', function () {
    $departement = Departement::create(['nom_departement' => 'Informatique']);
    $filiere = new Filiere(['nom_filiere' => 'Informatique', 'id_departement' => $departement->id_departement]);
    $filiere->code_filiere = 'INFO';
    $filiere->save();

    $niveau = Niveau::create(['libelle_niveau' => 'Licence 1']);
    $niveau->filieres()->attach($filiere);

    $this->patchJson("/api/niveaux/{$niveau->id_niveau}", [])
        ->assertOk()
        ->assertJsonPath('data.libelle_niveau', 'Licence 1')
        ->assertJsonPath('data.filieres.0.code_filiere', 'INFO');

    $this->patchJson("/api/niveaux/{$niveau->id_niveau}", ['libelle_niveau' => 'Licence 2'])
        ->assertOk()
        ->assertJsonPath('data.libelle_niveau', 'Licence 2')
        ->assertJsonPath('data.filieres.0.code_filiere', 'INFO');

    $this->assertDatabaseHas('filiere_niveau', [
        'id_niveau' => $niveau->id_niveau,
        'code_filiere' => 'INFO',
    ]);
});

test('filiere keys are strings', function () {
    expect((new Filiere())->getKeyType())->toBe('string');
});

test('filiere creation limits its code to ten characters', function () {
    $departement = Departement::create(['nom_departement' => 'Informatique']);

    $this->postJson('/api/filieres', [
        'code_filiere' => 'ABCDEFGHIJK',
        'nom_filiere' => 'Informatique',
        'id_departement' => $departement->id_departement,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('code_filiere');
});
