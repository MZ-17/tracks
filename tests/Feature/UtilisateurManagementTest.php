<?php

use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('it can create a student, register an enrollment, and link the student to a parent', function () {
    $this->seed(RolesSeeder::class);

    $now = now();
    $niveauId = DB::table('niveau')->insertGetId([
        'libelle_niveau' => 'Licence 1',
        'created_at' => $now,
        'updated_at' => $now,
    ], 'id_niveau');

    DB::table('classe')->insert([
        'code_classe' => 'L1-A',
        'nb_etudiant' => 25,
        'id_niveau' => $niveauId,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $anneeId = DB::table('annee_academique')
        ->where('libelle_annee_academique', '2026-2027')
        ->value('id_annee');

    $this->post(route('etudiants.store'), [
        'name_user' => 'Alice',
        'last_name_user' => 'Example',
        'email' => 'alice@example.test',
        'phone_number' => '0123456789',
        'date_of_birth' => now()->subYears(20)->toDateString(),
        'sexe' => 'F',
        'password' => 'password123',
        'code_classe' => 'L1-A',
        'id_annee' => $anneeId,
    ])->assertRedirect(route('etudiants.index'));

    $etudiant = User::where('email', 'alice@example.test')->firstOrFail();

    expect($etudiant->id_departement)->toBeNull()
        ->and($etudiant->roles()->where('libelle', 'etudiant')->exists())->toBeTrue();

    $this->assertDatabaseHas('inscription', [
        'id_user' => $etudiant->id_user,
        'code_classe' => 'L1-A',
        'id_annee' => $anneeId,
    ]);

    $this->post(route('parents.store'), [
        'name_user' => 'Bob',
        'last_name_user' => 'Example',
        'email' => 'bob@example.test',
        'phone_number' => '0123456788',
        'date_of_birth' => now()->subYears(40)->toDateString(),
        'sexe' => 'M',
        'password' => 'password123',
        'enfants' => [$etudiant->id_user],
    ])->assertRedirect(route('parents.index'));

    $parent = User::where('email', 'bob@example.test')->firstOrFail();

    expect($parent->enfants->modelKeys())->toBe([$etudiant->id_user]);

    $this->get(route('etudiants.index'))
        ->assertOk()
        ->assertSee('Gestion des étudiants');

    $this->get(route('parents.index'))
        ->assertOk()
        ->assertSee('Alice Example');
});

test('it does not expose the removed generic user route', function () {
    $this->get('/utilisateurs/inconnus/index')->assertNotFound();
});

test('it creates and updates classes and filieres using their foreign key ids', function () {
    $now = now();
    $departementId = DB::table('departement')->insertGetId([
        'nom_departement' => 'Informatique',
        'created_at' => $now,
        'updated_at' => $now,
    ], 'id_departement');
    $niveauId = DB::table('niveau')->insertGetId([
        'libelle_niveau' => 'Licence 1',
        'created_at' => $now,
        'updated_at' => $now,
    ], 'id_niveau');

    $this->post(route('classes.store'), [
        'code_classe' => 'L1-A',
        'nb_etudiant' => 30,
        'id_niveau' => $niveauId,
    ])->assertRedirect(route('classes.index'));

    $this->put(route('classes.update'), [
        'code_classe' => 'L1-A',
        'nb_etudiant' => 35,
        'id_niveau' => $niveauId,
    ])->assertRedirect(route('classes.index'));

    $this->assertDatabaseHas('classe', [
        'code_classe' => 'L1-A',
        'nb_etudiant' => 35,
        'id_niveau' => $niveauId,
    ]);

    $this->post(route('filieres.store'), [
        'code_filiere' => 'INFO',
        'nom_filiere' => 'Informatique',
        'id_departement' => $departementId,
    ])->assertRedirect(route('filieres.index'));

    $this->put(route('filieres.update'), [
        'code_filiere' => 'INFO',
        'nom_filiere' => 'Génie informatique',
        'id_departement' => $departementId,
    ])->assertRedirect(route('filieres.index'));

    $this->assertDatabaseHas('filiere', [
        'code_filiere' => 'INFO',
        'nom_filiere' => 'Génie informatique',
        'id_departement' => $departementId,
    ]);

    $this->get(route('classes.index'))
        ->assertOk()
        ->assertSee('value="' . $niveauId . '"', false);

    $this->get(route('filieres.index'))
        ->assertOk()
        ->assertSee('value="' . $departementId . '"', false);
});
