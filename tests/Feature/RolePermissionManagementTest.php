<?php

use App\Models\Permission;
use App\Models\Role;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('it manages custom roles, their permissions, and permissions', function () {
    $this->seed(RolesSeeder::class);

    $this->get(route('roles.index'))
        ->assertOk()
        ->assertSee('Rôles et permissions');

    $this->post(route('roles.permissions.store'), [
        'libelle_permission' => 'gerer_inscriptions',
    ])->assertRedirect(route('roles.index'));

    $permission = Permission::where('libelle_permission', 'gerer_inscriptions')->firstOrFail();

    $this->post(route('roles.store'), [
        'libelle' => 'gestionnaire',
        'permissions' => [$permission->id_permission],
    ])->assertRedirect(route('roles.index'));

    $role = Role::where('libelle', 'gestionnaire')->firstOrFail();
    expect($role->permissions->modelKeys())->toBe([$permission->id_permission]);

    $this->put(route('roles.permissions.update'), [
        'id_permission' => $permission->id_permission,
        'libelle_permission' => 'gerer_inscriptions_academiques',
    ])->assertRedirect(route('roles.index'));

    $this->put(route('roles.update'), [
        'id_role' => $role->id_role,
        'libelle' => 'gestionnaire_academique',
        'permissions' => [],
    ])->assertRedirect(route('roles.index'));

    $this->assertDatabaseHas('role', [
        'id_role' => $role->id_role,
        'libelle' => 'gestionnaire_academique',
    ]);
    $this->assertDatabaseMissing('role_permission', [
        'id_role' => $role->id_role,
        'id_permission' => $permission->id_permission,
    ]);

    $this->delete(route('roles.permissions.destroy'), [
        'id_permission' => $permission->id_permission,
    ])->assertRedirect(route('roles.index'));

    $this->delete(route('roles.destroy'), [
        'id_role' => $role->id_role,
    ])->assertRedirect(route('roles.index'));

    $this->assertDatabaseMissing('permission', ['id_permission' => $permission->id_permission]);
    $this->assertDatabaseMissing('role', ['id_role' => $role->id_role]);
});

test('it prevents renaming or deleting system roles', function () {
    $this->seed(RolesSeeder::class);

    $studentRole = Role::where('libelle', 'etudiant')->firstOrFail();

    $this->put(route('roles.update'), [
        'id_role' => $studentRole->id_role,
        'libelle' => 'etudiant_modifie',
    ])->assertSessionHasErrors('libelle');

    $this->delete(route('roles.destroy'), [
        'id_role' => $studentRole->id_role,
    ])->assertSessionHasErrors('libelle');

    $this->assertDatabaseHas('role', [
        'id_role' => $studentRole->id_role,
        'libelle' => 'etudiant',
    ]);
});
