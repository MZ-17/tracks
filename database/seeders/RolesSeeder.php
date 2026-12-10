<?php

namespace Database\Seeders;

use App\Models\AnneeAcademique;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['etudiant', 'enseignant', 'responsable academique', 'parent'] as $libelle) {
            Role::firstOrCreate(['libelle' => $libelle]);
        }

        AnneeAcademique::firstOrCreate(
            ['libelle_annee_academique' => '2026-2027'],
            [
                'date_debut_annee_academique' => '2026-10-01',
                'date_fin_annee_academique' => '2027-07-31',
                'statut' => 'actif',
            ]
        );
    }
}
